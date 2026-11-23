<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartCutomerRequest;
use App\Http\Requests\ProductInfoRequest;
use App\Models\CustomerAddress;
use App\Models\CustomerType;
use App\Models\Gender;
use App\Models\Order;
use App\Models\OrderPaymentRecord;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\StatusMaster;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    //
    
public function index(Request $request)
{
    // Column and table names are read from the model relations, so nothing is guessed:
    //   user()         -> orders.<customer fk>      => users.id
    //   statusMaster() -> orders.<status fk>        => status_masters.id
    $order     = new Order();
    $userRel   = $order->customer();
    $statusRel = $order->statusMaster();

    $userFk   = $userRel->getForeignKeyName();      // e.g. customer_id
    $statusFk = $statusRel->getForeignKeyName();    // e.g. status_master_id

    if ($request->ajax()) {

    //  $statusMasters = StatusMaster::all();
            // $badgeColors = [];
            // foreach ($statusMasters as $key => $value) {
            //     $badgeColors[$value->id]['color_code'] = $value->color_code;
            //     $badgeColors[$value->id]['name'] = $value->name;
            // }

        $query = Order::with([
                'customer:id,first_name,last_name',
                'statusMaster:id,name,meaning,color',
                'customer.customerDetail:id,user_id,phone_number',
            ])
            ->select([
                'orders.id',
                'orders.randomid',              // remove this line (and use order_number in the URL) if orders has no randomid
                'orders.invoice_number',
                'orders.order_number',
                'orders.order_date',
                'orders.total_amount',
                "orders.customer_id",               // foreign keys must be selected, or the eager loads come back empty
                "orders.status_master_id",
            ]);

           


        return DataTables::eloquent($query)

            // search + status dropdown
            ->filter(function ($q) use ($request, $statusFk) {
                if ($request->filled('status')) {
                    $q->where("orders.$statusFk", $request->status);
                }

                if ($search = trim((string) $request->input('search.value', ''))) {
                    $q->where(function ($w) use ($search) {
                        $w->where('orders.invoice_number', 'like', "%{$search}%")
                          ->orWhere('orders.order_number', 'like', "%{$search}%")
                          ->orWhereHas('user', function ($u) use ($search) {
                              $u->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$search}%"])
                                ->orWhere('email', 'like', "%{$search}%");
                          });

                        if (is_numeric($search)) {
                            $w->orWhere('orders.total_amount', $search);
                        }
                    });
                }
            }, true)

            // sort by customer name
            ->orderColumn('customer', function ($q, $dir) use ($userRel, $userFk) {
                $u = $userRel->getRelated();
                $q->orderBy(
                    $u->newQuery()
                        ->selectRaw("CONCAT(first_name, ' ', last_name)")
                        ->whereColumn($u->getTable() . '.' . $userRel->getOwnerKeyName(), "orders.$userFk")
                        ->limit(1),
                    $dir
                );
            })

            // sort by status label
            ->orderColumn('status_badge', function ($q, $dir) use ($statusRel, $statusFk) {
                $s = $statusRel->getRelated();
                $q->orderBy(
                    $s->newQuery()
                        ->select('meaning')
                        ->whereColumn($s->getTable() . '.' . $statusRel->getOwnerKeyName(), "orders.$statusFk")
                        ->limit(1),
                    $dir
                );
            })

            // order_date sorts on the real column, only the display is formatted
            ->editColumn('order_date', fn ($o) => $o->order_date
                ? \Carbon\Carbon::parse($o->order_date)->format('d M Y')
                : '—')
            ->editColumn('invoice_number', fn ($o) => e($o->invoice_number ?: '—'))
            ->editColumn('total_amount', fn ($o) => '₹' . number_format((float) $o->total_amount, 2))

            ->addColumn('customer', function ($o) {
                $name = trim(($o->customer->first_name ?? '') . ' ' . ($o->customer->last_name ?? ''));
                return e($name !== '' ? $name : '—');
            })

            // status_masters: name = code (P, S, D, C, R), meaning = label
            ->addColumn('status_badge', function ($o) {
                $m = $o->statusMaster;
                if (!$m) return '<span class="badge badge-light">—</span>';

                $color = $m->color_code ?? '#EDB226';
                return '<span style="padding:5px;border-radius:5px;background:' . $color . '">'.$m->meaning.'</span>';
            })

            ->addColumn('action', function ($o) {
                $view = \Illuminate\Support\Facades\Route::has('admin.masters.orders.view')
                    ? route('admin.masters.orders.view', $o->randomid)
                    : '#';

                return '<a href="' . $view . '" title="View Order"><i class="fas fa-eye text-info"></i></a>';
            })

            ->rawColumns(['status_badge', 'action'])
            ->toJson();
    }

        return view('admin.orders.index', [
            'statuses' => StatusMaster::orderBy($statusRel->getOwnerKeyName())->get(['id', 'name', 'meaning','color']),
        ]);
    }

    public function searchProducts(Request $request){
        if ($request->ajax()) {
            $search = $request->search;
            // $getInfo['searchProducts'] = Product::select(['randomid','id', 'name', 'category_id', 'brand_id', 'gender_id'])
            //     ->withSum('productPrices as total_quantity', 'quantity')
            //     ->having('total_quantity', '>', 0) // checking total quantity is not zero
            //     ->where('status', '0')
            //     ->whereNot('form_step_counter', '1')
            //     // Search across Product name OR related models
            //     ->where(function ($query) use ($search) {
            //         $query->where('name', 'like', '%' . $search . '%')
            //             ->orWhereHas('category', function ($c) use ($search) {
            //                 $c->where('status', '0')
            //                     ->where('name', 'like', '%' . $search . '%');
            //             })
            //             ->orWhereHas('brand', function ($b) use ($search) {
            //                 $b->where('status', '0')
            //                     ->where('name', 'like', '%' . $search . '%');
            //             })
            //             ->orWhereHas('gender', function ($g) use ($search) {
            //                 $g->where('name', 'like', '%' . $search . '%');
            //             });
            //     })
            //     ->with([
            //         'category' => fn($c) => $c->select(['id', 'name'])->where('status', '0'),
            //         'brand' => fn($b) => $b->select(['id', 'name'])->where('status', '0'),
            //         'gender' => fn($g) => $g->select(['id', 'name']),
            //         'productPrices' => fn($pp) => $pp->select(['id','product_id','brand_size_id','sku','mrp_price','selling_price','color_id'])->where('status', '0')->where('quantity', '>', '0'),
            //         'productPrices.brandSize:id,size',                        
            //         'productPrices.color:id,name,color_code'                        
            //         ])
            //         // Automatically adds a `product_prices_sum_quantity` attribute
                    
            //         ->get();

            $getInfo['searchProducts'] = ProductPrice::select([
                'id',
                'product_id',
                'quantity',
                'brand_size_id',
                'sku',
                'mrp_price',
                'selling_price',
                'color_id',
                'discount_percentage'
            ])
                ->with([
                            'product' => function ($query) {
                                $query->select('id', 'brand_id', 'category_id', 'name', 'randomid', 'slug', 'image', 'gst');
                            },
                            'product.brand:id,name',
                            'product.galleries' => function ($query) {
                                $query->select('id', 'file_name', 'product_id','color_id')
                                    ->where('file_type', 'image');
                            },
                            'brandSize:id,size',
                            'color:id,name,color_code'
                        ])
                        ->where('status', '0')
                        ->where('sku', 'like', "%{$search}%")
                        ->whereHas('product', fn($q) => $q->where('status', '0'))
                        ->whereHas('product.category', fn($q) => $q->where('status', '0'))
                        ->whereHas('product.brand', fn($q) => $q->where('status', '0'))
                        ->get()
                        ->each(function ($price) {
                            if ($price->product && $price->product->galleries) {
                                $uniqueGalleries = $price->product->galleries->unique('color_id')->values();
                                $price->product->setRelation('galleries', $uniqueGalleries);
                            }
                        });

                

            //  return $getInfo['searchProducts'];
            
            return response()->json($getInfo);
        }
    }

    public function create(){
        $customerTypes = CustomerType::where('status', '0')->get();
        $genders = Gender::all();
        return view('admin.orders.create',compact('customerTypes','genders'));
    }

    public function productStore(Request $request){
        //   return $request;
        if ($request->ajax()) {
            $request->validate([
                    'items.*' => ['required', 'array', 'min:1'],
                    'items.*.sku' => ['required','exists:product_prices,sku'],
                    'items.*.name' => ['required'],
                    'items.*.color' => ['required'],
                    'items.*.color_id' => ['required','integer'],
                    'items.*.size' => ['required'],
                    'items.*.size_id' => ['required','integer'],
                    'items.*.quantity' => ['required'],
                    'items.*.slug' => ['required'],
                    'items.*.selling_price' => ['required'],
                    'items.*.mrp' => ['required'],
                ]);
              try {
                        $sessionId = $request->sessionId;
                        $cartData = $request->session()->get('cartData', []);

                        $currentCart = $cartData[$sessionId] ?? [];
                        if(isset($currentCart['products'])){
                            $currentCart['products'] = [];
                        }
                        $currentCart['products'] = $request->items;

                        $cartData[$sessionId] = $currentCart;
                        $request->session()->put('cartData', $cartData);

                        return response()->json([
                            'status' => true,
                            'msg' => 'Products are added to the cart.',
                            'data' => $cartData[$sessionId],
                        ]);
                    
              } catch (\Throwable $th) {
                    return response()->json(['status'=>false,'msg'=>$th->getMessage()]);
              }  

            
        }else{
            return response()->json(['status'=>false,'msg'=>'Not a valid method.']);
        }
    }

    public function searchCustomer(Request $request){
        if ($request->ajax()) {
            $customerType = $request->search['type'];
            $query =$request->search['query'];

            $customer = User::where('status', '0')
                    ->with(['customerAddresses', 'customerDetail'])
                    ->when($customerType, function ($queryBuilder, $type) {
                        $queryBuilder->withWhereHas('customerDetail', function ($q) use ($type) {
                            if ($type > '0') {
                                $q->where('customer_types_id', $type);
                            }
                        });
                    })
                    ->when($query, function ($queryBuilder, $search) {
                        $queryBuilder->where(function ($subQuery) use ($search) {
                            $subQuery->where('first_name', 'LIKE', "%{$search}%")
                                ->orWhere('last_name', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%")
                                ->orWhereHas('customerDetail', function ($q) use ($search) {
                                    $q->where('phone_number', 'LIKE', "%{$search}%")
                                        ->orWhere('alt_phone_number', 'LIKE', "%{$search}%");
                                })
                                ->orWhereHas('customerAddresses', function ($q) use ($search) {
                                    $q->where('is_default','1')->where('city', 'LIKE', "%{$search}%")
                                        ->orWhere('pin', 'LIKE', "%{$search}%");
                                });
                        });
                    })
                    ->get();



            return response()->json($customer);
        }
    }

    public function saveCustomer(CartCutomerRequest $request){
        
        if ($request->ajax()) {
           $validated = $request->validated();
            //  return $validated;
                try {
                    $sessionId = $request->sessionId;
                    $cartData = $request->session()->get('cartData', []);

                    // Keep existing sessionId bucket (including existing products if present)
                    $currentCart = $cartData[$sessionId] ?? [];
                    

                    if (isset($currentCart['customer'])) {
                        $currentCart['customer'] = [];
                    }

                    $currentCart['customer'] = $validated;

                    $cartData[$sessionId] = $currentCart;
                    $request->session()->put('cartData', $cartData);

                    return response()->json([
                        'status' => true,
                        'msg' => 'Customer Information added.',
                        'data' => $cartData[$sessionId],
                    ]);
                } catch (\Throwable $th) {
                    return response()->json([
                        'status' => false,
                        'msg' => 'Please enter all mandatory fields[' . $th->getMessage() . ']',
                    ]);
                }
        }else{
            return response()->json(['status'=>false,'msg'=>'Not a valid method.']);
        }
       
    }
    public function getCartData(Request $request){
        if ($request->ajax()) {
            $cartData = $request->session()->get('cartData');
            $returnData = isset($cartData[$request->sessionId]) ? $cartData[$request->sessionId] : [];
            return response()->json(['status'=>true,'data'=>$returnData]);
        }
    }
   public function orderAction(Request $request)
    {

        

        if (!$request->ajax()) {
            return response()->json([
                'status' => false,
                'msg'    => 'Invalid request type.',
            ], 400);
        }

        $validated = $request->validate([
            'parameters.cartSessionId'       => 'required',
            'parameters.payment_method'      => 'nullable',
            'parameters.payment_information' => 'nullable',
            'parameters.action_type'         => 'required|in:S,D',
        ]);

        try {
            $sessionId = $validated['parameters']['cartSessionId'];
           
            $cartInfo  = $request->session()->get('cartData')[$sessionId] ?? null;

            if (!$cartInfo) {
                return response()->json([
                    'status'     => false,
                    'error_code' => 'SESSION_EXPIRED',
                    'message'    => 'Cart session not found or expired.',
                ], 422);
            }

            // 1. Validate Products in Session Cart
            $productValidator = Validator::make(['products' => $cartInfo['products'] ?? []], [
                'products'                 => ['required', 'array', 'min:1'],
                'products.*.slug'          => ['required', 'string'],
                'products.*.quantity'      => ['required', 'integer', 'min:1'],
                'products.*.sku'           => ['required', 'string'],
                'products.*.name'          => ['required', 'string', 'max:100'],
                'products.*.color_id'      => ['required', 'integer'],
                'products.*.color'         => ['nullable', 'string'],
                'products.*.size_id'       => ['required', 'integer'],
                'products.*.size'          => ['nullable', 'string'],
                'products.*.selling_price' => ['required', 'numeric', 'min:0'],
                'products.*.mrp'           => ['required', 'numeric', 'min:0'],
            ]);

            if ($productValidator->fails()) {
                return response()->json([
                    'status'     => false,
                    'error_code' => 'PRD-VALIDATION',
                    'message'    => 'Product validation failed.',
                    'errors'     => $productValidator->errors(),
                ], 422);
            }

            // 2. Validate Customer in Session Cart
            try {
                $validatedCustomer = Validator::make(
                    $cartInfo['customer'] ?? [],
                    (new CartCutomerRequest())->rules()
                )->validate();





            } catch (ValidationException $th) {
                return response()->json([
                    'status'     => false,
                    'error_code' => 'CMR-VALIDATION',
                    'message'    => 'Customer validation failed.',
                    'errors'     => $th->errors(),
                ], 422);
            }

            $validatedProducts = $productValidator->validated()['products'];


            // return $validatedCustomer;
            // 3. Single Batch Query for All Variants & Snapshot Relations
            $skus = collect($validatedProducts)->pluck('sku')->unique();

            $dbVariants = ProductPrice::with([
                    'product.brand:id,name',
                    'product.category:id,name',
                    'product.gender:id,name',
                ])
                ->whereIn('sku', $skus)
                ->where('is_deleted', '0')
                ->get()
                ->keyBy(fn ($row) => "{$row->sku}_{$row->color_id}_{$row->brand_size_id}");

            // 4. Verify Every Product Variant, RandomID Match & Stock
            foreach ($validatedProducts as $item) {
                $compositeKey = "{$item['sku']}_{$item['color_id']}_{$item['size_id']}";
                $variant = $dbVariants->get($compositeKey);

                if (!$variant || !$variant->product || $variant->product->randomid !== $item['slug']) {
                    return response()->json([
                        'status'     => false,
                        'error_code' => 'INVALID_PRODUCT',
                        'message'    => "Product '{$item['name']}' (SKU: {$item['sku']}) is invalid or unavailable.",
                    ], 422);
                }

                if ($variant->quantity < $item['quantity']) {
                    return response()->json([
                        'status'     => false,
                        'error_code' => 'INSUFFICIENT_QUANTITY',
                        'message'    => "Only {$variant->quantity} left in stock for '{$item['name']}' ({$item['size']}).",
                    ], 422);
                }
            }

           
           // $customerId  = 1
            $placedOrder = $this->saveOrder($dbVariants, $validatedProducts, $validatedCustomer,$validated);
            // Optional: Clear this cart session after successful order placement
            $request->session()->forget("cartData.{$sessionId}");

            return response()->json([
                'status'       => true,
                'errors'       => '',
                'msg'          => 'Order has been placed successfully.',
                'order_number' => $placedOrder->order_number,
                'back'         => '0',
            ], 200);



        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'errors' => 'Something went wrong: ' . $th->getMessage(),
                'back'   => '1',
            ], 500);
        }
    }

    private function saveOrder(Collection $dbVariants, array $validatedProducts, array $validatedCustomer , array $validated): Order
    {
        DB::beginTransaction();

        try {

          
            $isOrderOrDraft = $validated['parameters']['action_type'];


            $totalAmount      = 0;
            $orderDetailsData = [];

            foreach ($validatedProducts as $item) {
                $compositeKey = "{$item['sku']}_{$item['color_id']}_{$item['size_id']}";
                $variant      = $dbVariants->get($compositeKey);
                $product      = $variant->product;

                $lineTotal    = $variant->selling_price * $item['quantity'];
                $totalAmount += $lineTotal;

                $orderDetailsData[] = [
                    'category_id'         => $product->category_id,
                    'product_id'          => $product->id,
                    'brand_id'            => $product->brand_id,
                    'brand_size_id'       => $variant->brand_size_id,
                    'color_id'            => $variant->color_id,
                    'gender_id'           => $product->gender_id,
                    'product_sku'         => $item['sku'],
                    'category_name'       => $product->category->name ?? '',
                    'product_name'        => $product->name,
                    'brand_name'          => $product->brand->name ?? '',
                    'brand_size_name'     => $item['size'] ?? '',
                    'color_name'          => $item['color'] ?? '',
                    'gender'              => $product->gender->name ?? '',
                    'quantity'            => $item['quantity'],
                    'buying_price'        => $variant->buying_price,
                    'gst'                 => $product->gst ?? 0,
                    'discount_percentage' => $variant->discount_percentage,
                    'mrp'                 => $variant->mrp_price,
                    'selling_price'       => $variant->selling_price,
                    'total'                => $lineTotal
                    
                ];

                // Decrement stock in product_prices
                ProductPrice::where('id', $variant->id)->decrement('quantity', $item['quantity']);
            }
            

             $phoneNo = $validatedCustomer['phone_number'];

            $findSameEmailAndPhone = User::where('email', $validatedCustomer['email'])
                ->orWhereHas('customerDetail', function ($u) use ($phoneNo) {
                    $u->where('phone_number', $phoneNo);
                })->first();

            if(!empty($findSameEmailAndPhone)) {
                $customerId = $findSameEmailAndPhone->id;
                $customerAddressId = CustomerAddress::where('user_id', $customerId)->where('is_default', '1')->select('id')->first();
            }else{
                $pass = Str::random(8);
                $createCustomer = User::create(
                    [
                        'email' => $validatedCustomer['email'],
                        'first_name' => $validatedCustomer['first_name'],
                        'last_name' => $validatedCustomer['last_name'],
                        'gender_id' => $validatedCustomer['gender_id'],
                        'status' => '1',
                        'password' => Hash::make($pass)
                    ]

                );
                $createCustomer->customerDetail()->create([
                    'phone' => $validatedCustomer['phone_number'],
                    'alt_phone_number' => $validatedCustomer['alt_phone_number'] ?? null,
                    'customer_type_id' => $validatedCustomer['customer_type_id'] ?? null,
                    'picture' => null,
                ]);
                $customerId = $createCustomer->id;
                 $customerAddress = CustomerAddress::create([

                    "user_id" => $customerId,
                    "email"=>  $validatedCustomer['email'],
                    "phone_number"=>  $validatedCustomer['phone_number'],
                    "alt_phone_number"=>  $validatedCustomer['alt_phone_number'],
                    "city"=>  $validatedCustomer['city'],
                    "district"=>  $validatedCustomer['district'],
                    "pin"=>  $validatedCustomer['pin'],
                    "state"=>  $validatedCustomer['state'],
                    "address_type"=>  $validatedCustomer['address_type'],
                    "is_default"=>  $validatedCustomer['is_default'],
                    "addressline_1"=>  $validatedCustomer['addressline_1'],
                    "addressline_2"=>  isset($validatedCustomer['addressline_1']) ? $validatedCustomer['addressline_1'] : null,
                    "landmark"=>  $validatedCustomer['landmark'],
                    "instruction"=>  $validatedCustomer['instruction']

            ]);
                $customerAddressId = $customerAddress->id;
            }

         // Create parent order
            $order = Order::create([
                'randomid'           => Str::random(20),
                'order_number'       => 'ORD-' . now()->format('YmdHis') . rand(10, 99),
                'invoice_number'     => 'INV-' . now()->format('YmdHis') . rand(10, 99),
                'order_date'         => now(),
                'customer_id'        => $customerId,
                'customer_address_id'        => $customerAddressId,
                'order_placed_by_id' => Auth::id(),
                'total_amount'       => $totalAmount,
                'status_master_id'   => $isOrderOrDraft == 'D' ? 7 : 1,
                'is_deleted'         => '0',
            ]);

            // Bulk insert all order_details rows
            $order->orderDetails()->createMany($orderDetailsData);

            OrderPaymentRecord::create(
                [
                    'order_id'=>$order->id,
                    'created_by_user_id'=>Auth::id(),
                    'payment_method'=>$validated['parameters']['payment_method'],
                    'payment_instruction'=>$validated['parameters']['payment_information']
                ]
            );


            DB::commit();

            return $order;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

}
