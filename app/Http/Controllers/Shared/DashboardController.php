<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // return 'here'; 
        $dahsboardStatus = [
            'pending_orders' => Order::where('status_master_id', '1')
                ->select('status_master_id')
                ->with('statusMaster:id,color')
                ,
            'shipped_orders' => Order::where('status_master_id', '2')
                ->select('status_master_id')
                ->with('statusMaster:id,color'),
            'user_count'=>User::role('customer')->whereIn('status',['0','1'])->count(),
            'product_count'=>Product::where('status','0')->count(),
            'product_variant'=>ProductPrice::where('status','0')->count()
                
        ];
        return view('admin.dashboard', compact('dahsboardStatus'));
    }


    public function customer()
    {
    //    return view('user.dashboard');
    }
}