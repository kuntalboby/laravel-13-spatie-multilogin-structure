<?php

namespace App\Services;

use App\Models\CustomerOrderAddress;
use App\Models\Order;
use App\Models\OrderPaymentRecord;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ActivityLoggerService $activityLoggerService,
    ) {}
    public function createOrder(array $validatedData)
    {
        
    //   return $validatedData;
        try {
            $isOrderOrDraft = $validatedData['parameters']['action_type']; //D/S
            $products = $validatedData['products'];
            $customer = $validatedData['customer'];
            $delivery_charges = isset($validatedData['parameters']['delivery_charges']) ? $validatedData['parameters']['delivery_charges'] : 0;
            $checkedItems = $this->validateCartItems($products);
            //   return $products;
              
            if(isset($checkedItems['errors'])){
                return response()->json([
                    'status' => false,
                    'type'=>'MISMATCHED',
                    'msg'    => $checkedItems['errors'],
                ], 200);
            }else{

                     DB::beginTransaction();

                    $totalAmount      = $delivery_charges;
                    $orderDetailsData = [];

                // return $checkedItems;
                        
                    foreach ($checkedItems as $item) {             
                        $lineTotal    = $item->selling_price * $item->ask_quantity;
                        $totalAmount += $lineTotal;
                        $variantId = $item->id;
                        $orderDetailsData[] = [
                            'product_price_id'       => $variantId,
                            // 'category_id'         => $item->product->category_id,
                            'product_id'          => $item->product->id,
                            // 'brand_id'            => $item->product->brand_id,
                            // 'brand_size_id'       => $item->brand_size_id,
                            // 'color_id'            => $item->color_id,
                            // 'gender_id'           => $item->product->gender_id,
                            'product_sku'         => $item->sku,
                            'category_name'       => $item->product->category->name ?? '',
                            'product_name'        => $item->product->name,
                            'brand_name'          => $item->product->brand->name ?? '',
                            'brand_size_name'     => $item->brandSize->size ?? '',
                            'color_name'          => $item->color->name ?? '',
                            'gender'              => $item->product->gender->name ?? '',
                            'quantity'            => $item->ask_quantity,
                            'buying_price'        => $item->buying_price,
                            'gst'                 => $item->product->gst ?? 0,
                            'discount_percentage' => $item->discount_percentage,
                            'mrp'                 => $item->mrp_price,
                            'selling_price'       => $item->selling_price,
                            'total'               => $lineTotal
                            
                        ];

                        // Decrement stock in product_prices
                        if($isOrderOrDraft == 'S'){
                            ProductPrice::where('id', $variantId)->lockForUpdate()
                                ->decrement('quantity', $item->ask_quantity);
                        } 
                    }

                    $phoneNo = $customer['phone_number'];
                    $email = $customer['email'];

                    $findSameEmailAndPhone = User::where('email', $email)
                    ->orWhereHas('customerDetail', function ($u) use ($phoneNo) {
                        $u->where('phone_number', $phoneNo);
                    })->first();



                    $customerAddress = CustomerOrderAddress::create([

                        "email"=>  $customer['email'],
                        "phone_number"=>  $customer['phone_number'],
                        "alt_phone_number"=>  $customer['alt_phone_number'],
                        "city"=>  $customer['city'],
                        "district"=>  $customer['district'],
                        "pin"=>  $customer['pin'],
                        "state"=>  $customer['state'],
                        "address_type"=>  $customer['address_type'],
                        "addressline_1"=>  $customer['addressline_1'],
                        "addressline_2"=>  isset($customer['addressline_1']) ? $customer['addressline_1'] : null,
                        "landmark"=>  $customer['landmark'],
                        "instruction"=>  $customer['instruction']

                    ]);
                            $customerAddressId = $customerAddress->id;
                            $customerId = $findSameEmailAndPhone->id;
                // Create parent order
                       $order = Order::create([
                            'randomid'           => Str::random(20),
                            'order_number'       => 'ORD-' . now()->format('YmdHis') . rand(10, 99),
                            'invoice_number'     => 'INV-' . now()->format('YmdHis') . rand(10, 99),
                            'order_date'         => now(),
                            'customer_id'        => $customerId,
                            'customer_order_address_id'=> $customerAddressId,
                            'order_placed_by_id' => Auth::id(),
                            'total_amount'       => $totalAmount,
                            'delivery_charges' => $delivery_charges,
                            'status_master_id'   => $isOrderOrDraft == 'D' ? 7 : 1,
                            'is_deleted'         => '0',
                        ]);

                        // Bulk insert all order_details rows
                        $order->orderDetails()->createMany($orderDetailsData);

                        OrderPaymentRecord::create([
                            'order_id'=>$order->id,
                            'created_by_user_id'=>Auth::id(),
                            'payment_method'=>$validatedData['parameters']['payment_method'],
                            'payment_instruction'=>$validatedData['parameters']['payment_information']
                    ]
                );
                DB::commit();
                     return response()->json([
                            'status' => true,
                            'type'=>'SUCCESS',
                            'msg'    => 'Order Placed',
                        ], 200);
            } //else end
           
            // 
            
             
           
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'type'=>'SAVE-FAILED',
                'msg'    => 'Cached Error'.$e,
            ], 200);
        }       

    }
    private function validateCartItems(array $cartItems)
    {

        // 1. Get all SKUs from the request: ['KURTA-KID-001', 'TSH-S']
        $productPriceIds = collect($cartItems)->pluck('productPriceId')->unique();
            $dbProducts = ProductPrice::whereIn('id', $productPriceIds)
                ->with('product:id,status,name,gst,category_id,brand_id,gender_id,color_id')
                ->with('product.category:id,name')
                ->with('product.brand:id,name')
                ->with('brandSize:id,size')
                ->whereHas('product', function ($q) {
                    $q->where('status', '0');
            })
            // ->lockForUpdate()
            ->get()
            ->keyBy('id');
        // return $dbProducts;
            // 3. Validate all 3 conditions in memory
           $errors = [];
        foreach ($cartItems as $item) {
            $productVariants = $dbProducts->get($item['productPriceId']);
                $productVariants->ask_quantity = $item['quantity'];
            if (!$productVariants) {
                    $errors['errors'][$item['id']][] = "Product ID {$item['id']} does not exist.";
            }
            if ($productVariants->status != '0') {
                $errors['errors'][$item['id']][] = "Currently product variant marked as out of stock.";
            }

            if ($productVariants->quantity < $item['quantity']) {
                    $errors['errors'][$item['id']][] = "Insufficient stock for {$item['id']}. Available: {$productVariants->quantity}";
            }

            if (round((float) $productVariants->selling_price, 2) !== round((float) $item['selling_price'], 2)) {
            
                    $errors['errors'][$item['id']][] = "Price mismatch detected for {$item['id']}.";
            }
            if ($productVariants->product->status != '0') {
                $errors['errors'][$item['id']][] = "Currently product marked as inactive.";
            }
        }

            return count($errors) > 0 ? $errors : $dbProducts;
        // return $dbProducts;
    }
    public function changeOrderStatus(object $params)
    {
        $notAllowed = [3, 4, 5]; // Delivered, Returned, Cancelled
        
        return DB::transaction(function () use ($params, $notAllowed , ) {
            // 1. Fetch and lock ONLY this specific order inside the transaction
            $order = Order::where('invoice_number', $params->invoice_number)
                ->with('orderDetails:id,order_id,quantity,product_sku')
                ->with('statusMaster:id,meaning')
                ->lockForUpdate()
                ->firstOrFail();
            $currentStatusName = $order->statusMaster->meaning; 
            // 2. Prevent status change if already Delivered, Returned, or Cancelled
            if (in_array($order->status_master_id, $notAllowed)) {
                return response()->json([
                    'status' => false,
                    'type'   => 'NOT-ALLOWED',
                    'msg'    => 'You can not change status.',
                ], 200);
            }


            /** @var Order $order */
            // 3. Update ONLY this fetched order record
            $order->update([
                'status_master_id' => $params->changed_master_status_id,
            ]);

            // 4. Restore product stock if Cancelled (4) or Returned (5)
            if (in_array((int) $params->changed_master_status_id, [4, 5], true)) {
                foreach ($order->orderDetails as $value) {
                    ProductPrice::where('sku', $value->product_sku)
                        ->lockForUpdate()
                        ->increment('quantity', $value->quantity);
                }
            }

            // 5. Record the status change history (auto-fills order_id)
            $order->orderStatusChanges()->create([
                'updated_by'    => Auth::id(),
                'changed_to_id' => $params->changed_master_status_id,
                'comment'       => $params->comment ?? null,
            ]);
            $newStatusName = $order->load('statusMaster')->statusMaster?->meaning;
            $dataPass = [
                'user_id'=>Auth::id(),
                'action_type'=>'ODR-STATUS-UPDATE',
                'message'=>'Status changed from '.$currentStatusName.' to '.$newStatusName
            ];
            $this->activityLoggerService->insertLogg($dataPass);

            return response()->json([
                'status' => true,
                'type'   => 'SUCCESS',
                'msg'    => 'Status has been updated',
            ], 200);
        });
    }

}
