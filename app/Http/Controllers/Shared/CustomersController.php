<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerAddressRequest;
use App\Http\Requests\CutomerRequest;
use App\Models\CustomerAddress;
use App\Models\CustomerType;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class CustomersController extends Controller
{
    //
    public function index(){
            $customerTypes = CustomerType::where('status', '0')->orderByDesc('id')->get();
            $genders = Gender::all();

            $customers = User::query()
                ->role('customer')
                ->with('customerDetail')
                ->with(['customerAddresses' => function ($q) {
                    $q->orderByDesc('is_default');
                }])
                ->latest()
                ->paginate(config('app.pagination_count'))
                ->withQueryString();
        // return $customers;


        return view('admin.masters.customers',compact('customerTypes','genders','customers'));
    }
    public function create(){
        $customerTypes = CustomerType::where('status', '0')->orderByDesc('id')->get();
        $genders = Gender::all();
        $customerDetails = [];//empty for create
        return view('admin.masters.add-customer',compact('customerTypes','genders','customerDetails'));
        
    }

   public function store(CutomerRequest $request){
    $validated = $request->validated();

    DB::beginTransaction();

    try {
        $pass = Str::random(7);

        $newUser = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'] ?? null,
            'gender_id'  => (int) $validated['gender_id'],
            'password'   => Hash::make($pass),
            'status'     => '1',
        ]);

        $newUser->customerDetail()->create([
            'phone_number'      => $validated['phone_number'],
            'alt_phone_number'  => $validated['alt_phone_number'] ?? null,
            'customer_types_id' => (int) $validated['customer_types_id'],
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $newUser->assignRole($customerRole);

        DB::commit();

        return redirect()
            ->route('admin.masters.customer.addresses', [
                    'slug' => $newUser->randomid,
                    'q'    => 'new',
                ])
            ->with('response', 'success')
            ->with('message', 'Customer added successfully. Please add address for this customer.');

    } catch (\Throwable $th) {
        DB::rollBack();
            return redirect()
            ->back()
            ->with('response', 'danger')
            ->with('message', 'Customer has not been added. '.$th->getMessage());
       
    }
}

    public function updateCustomer(string $slug){
        $customerDetails = User::role('customer')->where('randomid',$slug)
            ->with('customerDetail')
            ->with('customerAddresses')
            ->firstOrfail();
        $customerTypes = CustomerType::where('status', '0')->orderByDesc('id')->get();
        $genders = Gender::all();

        //  return $customerDetails;
        return view('admin.masters.edit-customer', compact('customerDetails','customerTypes','genders')); 
    }
    public function addresses(string $slug){
        $customerDetails = User::role('customer')
            ->where('randomid', $slug)
            ->with([
                'customerDetail',
                'customerAddresses' => function ($q) {
                    $q->orderByDesc('is_default');
                }
            ])
            // ->whereHas('customerAddresses') // Keep only if you require the user to have at least 1 address
            ->firstOrFail();
        $customerTypes = CustomerType::where('status', '0')->orderByDesc('id')->get();
        $genders = Gender::all();

        //  return $customerDetails;
        return view('admin.masters.customer-addresses', compact('customerDetails','customerTypes','genders')); 
    }

    public function createOrUpdateAddress(CustomerAddressRequest $customerAddressRequest, $userSlug, $slug = null)
    {
        //  return $customerAddressRequest;
        try {
            DB::beginTransaction();
                 $validated = $customerAddressRequest->validated();
                $user = User::where('randomid', $userSlug)->firstOrFail();
                $validated['user_id'] = $user->id;

                // 2. Ensure is_default matches enum('0', '1') even if checkbox is unchecked
                $validated['is_default'] = !empty($validated['is_default']) ? '1' : '0';

                // 3. Keep existing $slug on update, or generate a new one on create
                // $addressSlug = $slug ?? Str::random(20);
                if($validated['is_default'] == '1' && $slug!=''){
                    CustomerAddress::where('user_id', $user->id)->update(['is_default' => '0']);

                }
                CustomerAddress::updateOrCreate(
                    ['slug' => $slug],
                    $validated
                );
            DB::commit();
                return redirect()->back()->with([
                    'response' => 'success',
                    'message'  => $slug ? 'Address updated successfully!' : 'Address created successfully!',
                ]);
        } catch (\Exception $e) {
             DB::rollBack();
            return redirect()->back()->withInput()->with([
            'response' => 'danger',
            'message'  => 'Something went wrong: ' . $e->getMessage(),
            ]);
        }
        
    }

}
