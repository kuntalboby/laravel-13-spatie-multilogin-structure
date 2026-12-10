<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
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
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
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
    
public function index(Request $request){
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
                'orderStatusChanges:id,updated_by,changed_to_id,comment,created_at',
                'orderStatusChanges.user:id,first_name,last_name',
                'orderStatusChanges.statusMaster:id,meaning,color'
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
            ])->orderByDesc('id');

           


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

                $color = $m->color ? $m->color : '#EDB226';
                 $notAllow = [4,5,6];
                    if(in_array($o->status_master_id,$notAllow)) {
                       return '<span style="cursor:pointer;padding:5px;border-radius:5px;background:' . $color . '">' . $m->meaning . '</span>';
                    } else {
                        return '<span class="changeOrdStatus"
                        data-status-id="' . $m->id . '"
                        data-order-invoice="' . $o->invoice_number . '"
                        data-code="' . $color . '" style="cursor:pointer;padding:5px;border-radius:5px;background:' . $color . '">' . $m->meaning . '</span>';
                    }
              })

            ->addColumn('action', function ($o) {
                $view =route('admin.order.order-view',$o->randomid);
                // $invoice =route('admin.order.order-invoice',$o->randomid);
                    $invIno = "'".$o->invoice_number."'";
                   
                        return '<a href="' . $view . '" title="View Order"><i class="fas fa-eye text-info"></i></a> 
                        <a class="order_invoice invoice_' . $o->randomid . '"
                         href="javascript:void(0);" 
                         onclick="downloadInvoice(' . $invIno . ')"
                         data-id="' . $o->randomid . '"
                         id="order_invoice_' . $o->randomid . '"
                         title="View Invoice">
                            <i class="fas fa-solid fa-file-invoice text-warning ml-2"></i>
                        </a> ';
                    
            })

            ->rawColumns(['status_badge', 'action'])
            ->toJson();
    }

        return view('admin.orders.index', [
            'statuses' => StatusMaster::orderBy($statusRel->getOwnerKeyName())->get(['id', 'name', 'meaning','color']),
        ]);
    }

    public function searchProducts(Request $request){
        // return $request;
        if ($request->ajax()) {
            $excludedSku = $request->excluded ?  $request->excluded:[];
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
                        ->whereNotIn('sku',$excludedSku)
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
        $customerTypes = CustomerType::where('status', '0')->orderByDesc('id')->get();
        $genders = Gender::all();

        $customers = User::role('customer')->with('customerDetail')->whereIn('status', ['0','1'])->get();
        // return $customers;      

        return view('admin.orders.create',compact('customerTypes','genders','customers'));
    }

    public function searchCustomer(Request $request){
        if ($request->ajax()) {
            // $customerType = $request->search['type'];
            $query =$request->search['query'];
            // return $request;
            $customer = User::role('customer')
            ->with('customerDetail')
            ->where('randomid', $query)
            ->select('first_name','last_name','gender_id','randomid','id','email')
            ->whereIn('status',['0','1'])
            ->with(['customerAddresses' => function ($q) {
                    $q->orderByDesc('is_default');
            }])
            // ->when($customerType > 0, function ($q, $customerType) {
            //     $q->withWhereHas('customerDetail', function ($subQuery) use ($customerType) {
            //         $subQuery->where('customer_types_id', $customerType);
            //     });
            // }, function ($q) {
            //     // Optional: still load customerDetail if $customerType is null/empty
            //     $q->with('customerDetail');
            // })
            ->first();
                
            
            return response()->json($customer);
        }
    }

    // public function saveCustomer(CartCutomerRequest $request){
        
    //     if ($request->ajax()) {
    //        $validated = $request->validated();
    //         //  return $validated;
    //             try {
    //                 $sessionId = $request->sessionId;
    //                 $cartData = $request->session()->get('cartData', []);

    //                 // Keep existing sessionId bucket (including existing products if present)
    //                 $currentCart = $cartData[$sessionId] ?? [];
                    

    //                 if (isset($currentCart['customer'])) {
    //                     $currentCart['customer'] = [];
    //                 }

    //                 $currentCart['customer'] = $validated;

    //                 $cartData[$sessionId] = $currentCart;
    //                 $request->session()->put('cartData', $cartData);

    //                 return response()->json([
    //                     'status' => true,
    //                     'msg' => 'Customer Information added.',
    //                     'data' => $cartData[$sessionId],
    //                 ]);
    //             } catch (\Throwable $th) {
    //                 return response()->json([
    //                     'status' => false,
    //                     'msg' => 'Please enter all mandatory fields[' . $th->getMessage() . ']',
    //                 ]);
    //             }
    //     }else{
    //         return response()->json(['status'=>false,'msg'=>'Not a valid method.']);
    //     }
       
    // }
    // public function getCartData(Request $request){
    //     if ($request->ajax()) {
    //         $cartData = $request->session()->get('cartData');
    //         $returnData = isset($cartData[$request->sessionId]) ? $cartData[$request->sessionId] : [];
    //         return response()->json(['status'=>true,'data'=>$returnData]);
    //     }
    // }

    // public function restoreCartSession(Request $request){
    //     if ($request->ajax()) {
    //         $cartData = $request->session()->get('cartData');
    //         // return $cartData;
    //         if(isset($cartData[$request->sessionId]['products'])){
    //             $currentCart = $cartData[$request->sessionId]['products'];
    //             foreach($cartData[$request->sessionId]['products'] as $prod){
    //                 if($prod['slug'] != $request->itemId){
    //                     $currentCart = $prod;
    //                 }

    //             $cartData[$request->sessionId] = $currentCart;
    //             $request->session()->put('cartData', $cartData);
    //             return response()->json(['status'=>true,'msg'=>'delete from session']);
    //             }
    //         }else{
    //             return response()->json(['status'=>true]);
    //         }
    //     }
    // }
   public function orderAction(OrderRequest $request , OrderService $orderService)
    {
        //  return $request;
    if ($request->ajax()) {
        $validated = $request->validated();

        //  return $validated;
            $response = $orderService->createOrder($validated);
            return $response;
        } else {

            return response()->json([
                'status' => false,
                'msg' => 'Invalid request type.',
            ], 400);
        }
    }

    public function orderStatusChnage(Request $request , OrderService $orderService){
        if ($request->ajax()) {
            $request->validate([
                'changed_master_status_id' => ['required','exists:status_masters,id'],
                'comment' => ['nullable','max:500'],
                'invoice_number'=>['required','exists:orders,invoice_number'],
            ]);
            try {
                $response = $orderService->changeOrderStatus($request);
                return $response;

            } catch (\Throwable $th) {
                return response()->json([
                'status' => false,
                'msg' => 'Invalid request type.'.$th,
            ], 400);
            }
           

        }
    }
    public function downloadInvoice(string $invoice_number){
            try {
            
            $order = Order::with([
                'orderDetails',
                'customer:id,first_name,last_name',
                'customerOrderAddress',
                'statusMaster:id,meaning,color'])->where('invoice_number', $invoice_number)->first();
            
            // return $order;
                if (!$order) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Invoice not found.'
                ], 404);
            }
                    
                     $pdf = Pdf::loadView('invoices.order', compact('order'))
                            ->setPaper('a4', 'portrait');
                    return $pdf->download("invoice-{$order->invoice_number}.pdf");

            } catch (\Throwable $th) {
                return response()->json([
                    'status' => false,
                    'msg' => $th->getMessage()
                ], 404);
            }
            
    }

    public function orderView(string $randomId){

        $order = Order::where('randomid', $randomId)
            ->with(
                [
                    'orderDetails',
                    'customer:id,first_name,last_name',
                    'customerOrderAddress',
                    'statusMaster',
                    'statusMaster:id,meaning,color',
                    'orderStatusChanges',
                    'invendotryUser:id,first_name,last_name'

                ]
            )
            ->firstOrFail();
        $statusMasters = StatusMaster::select('id','meaning')->whereNotIn('id',[6,7])->get();
        // return $order;
       return view('admin.orders.order-view',compact('order','statusMasters'));
    }

    public function orderReturn(OrderService $orderService , Request $request ){
       try {
        $validate =  $request->validate([
                'action_type' => ['required','in:"PR","C"'],
                'order_slug'=>['required','exists:orders,randomid'],
                'status_comment' => ['nullable','max:800'],
                'order_invoice_number'=>['required','exists:orders,invoice_number'],
                'new_quantity.*' => ['required'],
            ]);
            $response = $orderService->returnManagement($validate);
            
            // return $response;
            session()->flash('response', $response['response']);
            return redirect()->back()->with('message', $response['msg']);
            

             

       } catch (ValidationException $th) {
                session()->flash('response', 'danger');
                 return redirect()->back()->with('message', $th->getMessage());
       }


    }
    public function draftToConfirm(OrderService $orderService,Request $request){
        // return $request;
        try {
            $request->validate([
                    'orderSlug' => ['required', 'exists:orders,randomid'],
            ]);

            $response = $orderService->checkItemsAvailability($request->orderSlug);
        //  return $response;
           return response()->json([
                    'status' => $response['status'],
                    'response' => $response['response'],
                    'msg' => $response['msg']
                ], 200);

        } catch (ValidationException $th) {
            // return $th;
                 return response()->json([
                    'status' => false,
                    'response' => 'danger',
                    'msg' => 'Invalid order!'
                ], 200);
        }
            

    }

}
