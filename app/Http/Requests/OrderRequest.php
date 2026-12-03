<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //cart session 
            "parameters.cartSessionId"=>  ['required'],
            "parameters.payment_method"=>  ['required'],
            "parameters.payment_information"=>  ['nullable'],
            "parameters.delivery_charges"=>  ['nullable'],
            "parameters.gst"=>  ['nullable'],
            "parameters.discount_percentage"=>  ['nullable'],
            "parameters.action_type"=> ['required','in:"S","D"'],
            // customer
            
            // 'customer.customer_types_id' => ['required','exists:customer_types,id'],
            'customer.first_name' => ['required', 'max:100'],
            'customer.last_name' => ['required', 'max:100'],
            'customer.email' => ['nullable', 'email'],
            'customer.order_date' => ['required', 'date'],
            'customer.phone_number'  => ['required'],
            'customer.alt_phone_number'  => ['nullable'],
            'customer.city' => ['required'],
            'customer.district' => ['required'],
            'customer.pin'=>['required','integer','digits:6'],
            'customer.state' => ['required'],
            'customer.address_type'=>['required'],
            'customer.is_default'=>['nullable','in:0,1'],
            'customer.addressline_1'=>['required'],
            'customer.landmark'=>['nullable'],
            'customer.instruction'=>['nullable'],
           
            // products
            'products.*' => ['required', 'array', 'min:1'],
            'products.*.productPriceId' => ['required','exists:product_prices,id'],
            'products.*.sku' => ['required','exists:product_prices,sku'],
            'products.*.productName' => ['required'],
            'products.*.randomId' => ['required'],
            'products.*.size_id' => ['required','integer'],
            'products.*.color_id' => ['required','integer'],      
            'products.*.quantity' => ['required'],     
            'products.*.selling_price' => ['required'],     
            'products.*.color' => ['required'],     
            'products.*.size' => ['required'],     
        ];
    }
}
