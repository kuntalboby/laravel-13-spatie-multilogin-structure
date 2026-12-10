<?php

namespace App\Services;

use App\Models\CustomerOrderAddress;
use App\Models\Order;
use App\Models\OrderPaymentRecord;
use App\Models\OrderStatusChange;
use App\Models\ProductPrice;
use App\Models\ReturnOrExchange;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

            // 4. Restore product stock if Cancelled (4) or partially Returned (5)
            if (in_array((int) $params->changed_master_status_id, [4, 6], true)) {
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

    public function returnManagement(array $validatedItems){
        $invoice = $validatedItems['order_invoice_number'];
        $actionType = $validatedItems['action_type'];
        $items = $validatedItems['new_quantity'];
        $order_slug = $validatedItems['order_slug'];
        $comment = $validatedItems['status_comment'];
         $whereOrderDetailsId = array_keys($items);
        /** @var \App\Models\Order|null $order */
            $order = Order::where('invoice_number', $invoice)
                ->where('randomid', $order_slug)
                ->with(['statusMaster:id,meaning','orderDetails' => function ($q) use ($whereOrderDetailsId) {
                    $q->select('id', 'order_id', 'product_price_id', 'quantity', 'selling_price', 'total')
                    ->whereIn('id', $whereOrderDetailsId);
                }])
                ->lockForUpdate()
                ->first();

        $currentStatusName = $order->statusMaster->meaning;
        // return $validatedItems;
        if($actionType == 'PR'){ //partial returned
            

        try {
            DB::beginTransaction();


                $orderAmount = $order ? (float) $order->total_amount : 0;
                $actionTakenBy = Auth::id();

                if ($order && $order->orderDetails->isNotEmpty()) {
                    foreach ($order->orderDetails as $orderDetail) {
                        $returnQty = (int) ($items[$orderDetail->id] ?? 0);

                        if ($returnQty > 0) {
                            $currentQty = (int) $orderDetail->quantity;
                            $selling_price = (float) $orderDetail->selling_price;
                            $product_price_id = $orderDetail->product_price_id;

                            if ($returnQty >= $currentQty) {
                                $deductQuantity = $currentQty;
                                $newQuantity = 0;
                            } else {
                                $deductQuantity = $returnQty;
                                $newQuantity = $currentQty - $returnQty;
                            }

                            $remainingTotal = $newQuantity * $selling_price;
                            $refundedAmount = $deductQuantity * $selling_price;
                            $orderAmount = max(0, $orderAmount - $refundedAmount);

                            $orderDetail->update([
                                'quantity' => $newQuantity,
                                'total'    => $remainingTotal,
                            ]);

                            ReturnOrExchange::create([
                                'order_detail_id'   => $orderDetail->id,
                                'action_takenby_id' => $actionTakenBy,
                                'action_type'       => 'R',
                                'returned_quantity' => $deductQuantity,
                                'selling_price'     => $selling_price,
                            ]);

                            if ($product_price_id) {
                                ProductPrice::where('id', $product_price_id)
                                    ->lockForUpdate()
                                    ->increment('quantity', $deductQuantity);
                            }
                        }
                        //order status change tracker
                    }

                    $hasRemainingItems = $order->orderDetails()->where('quantity', '>', 0)->exists();

                    if (!$hasRemainingItems) {
                        $statusTypeId = 4; // returned
                        $orderAmount = 0;
                    } else {
                        $statusTypeId = 6; // partially returned
                    }

                    $order->update([
                        'status_master_id' => $statusTypeId,
                        'total_amount'     => $orderAmount,
                    ]);

                    $order->orderStatusChanges()->create([
                        'updated_by'    => Auth::id(),
                        'changed_to_id' => $statusTypeId,
                        'comment'       => $comment ?? null,
                    ]);

                    $dataPass = [
                        'user_id'=>Auth::id(),
                        'action_type'=>'ODR-STATUS-UPDATE',
                        'message'=>'Status changed from '.$currentStatusName.' to '. $statusTypeId ? 'Returned' : 'Partially Returned'
                    ];
                    $this->activityLoggerService->insertLogg($dataPass);
                }

                DB::commit();
                $response = ['status' => true, 'response' => 'success','msg'=>'Order has been partially cancelled'];
                return $response;
            } catch (\Throwable $e) {
                DB::rollBack();
                 $response = ['status' => false, 'response' => 'danger','msg'=>$e->getMessage()];
                 return $response;
            }
                // return $order;
        }elseif($actionType == 'C'){ // Cancel 
            try {
                DB::beginTransaction();
                
                if ($order && $order->orderDetails->isNotEmpty()) {
                    foreach ($order->orderDetails as $value) {
                        ProductPrice::where('id', $value->product_price_id)
                                    ->lockForUpdate()
                                    ->increment('quantity', $value->quantity);
                    }
                    $order->update([
                            'status_master_id' => 5, //cancelled
                    ]);

                    $order->orderStatusChanges()->create([
                        'updated_by'    => Auth::id(),
                        'changed_to_id' => 5,
                        'comment'       => $comment ?? null,
                    ]);

                     $dataPass = [
                        'user_id'=>Auth::id(),
                        'action_type'=>'ODR-STATUS-UPDATE',
                        'message'=>'Status changed from '.$currentStatusName.' to Cancelled'
                    ];
                    $this->activityLoggerService->insertLogg($dataPass);
                       
                }
                DB::commit();

                 $response = ['status' => true, 'response' => 'success','msg'=>'Order has been cancelled'];
                 return $response;

            } catch (\Throwable $e) {
                DB::rollBack();
                 $response = ['status' => false, 'response' => 'danger','msg'=>$e->getMessage()];
                 return $response;
            }
                 
        }
//  return $order;
    }

    public function checkItemsAvailability(string $oderSlug){
        try {
            DB::beginTransaction();
            
            $order = Order::where('randomid', $oderSlug)
                ->where('status_master_id', 7) // draft mode
                ->with('orderDetails:id,order_id,product_price_id,product_id,quantity,selling_price')
                ->select('id', 'status_master_id') // Fixed: separate arguments for select()
                ->lockForUpdate()
                ->first();

                // return $order;

            if (!$order) {
                DB::rollBack();
                return [
                    'status'   => false,
                    'response' => 'danger',
                    'msg'      => 'Invalid order!'
                ];
            }

            foreach ($order->orderDetails as $item) {
        // 2. Lock the specific ProductPrice row and verify ID, price, status, and stock
                $productPrice = ProductPrice::where('id', $item->product_price_id)
                    ->where('selling_price', (float) $item->selling_price)
                    ->where('status', '0')
                    ->where('quantity', '>=', (int) $item->quantity)
                    ->lockForUpdate()
                    ->first();

                if (!$productPrice) {
                    DB::rollBack();
                    return [
                        'status'   => false,
                        'response' => 'danger',
                        'msg'      => 'Selling prices have changed, or there is insufficient quantity.'
                    ];
                }

                // 3. Decrement
                $productPrice->decrement('quantity', (int) $item->quantity);
             }

            // 4. Update order status
           Order::where('id', $order->id)->update([
                'status_master_id' => '1',
            ]);

            OrderStatusChange::create([
                'order_id'   => $order->id,
                'updated_by' => Auth::id(),
                'changed_to_id' => '1',
                'comment'    => 'Changed status from draft to pending',
            ]);

             DB::commit();

                return [
                    'status'   => true,
                    'response' => 'success', // Fixed: changed from 'danger' to 'success'
                    'msg'      => 'Order has been placed'
                ];

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Order-draft-to-confirm : '.$th);
            // return $th;
            return [
                'status'   => false,
                'response' => 'danger',
                'msg'      => 'Something went wrong in the time of order fetching.'
            ];
        }

         
    }

}
