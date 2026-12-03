<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class CutomerRequest extends FormRequest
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
            // 'customer.first_name' => ['required', 'max:100'],
            // 'customer.last_name' => ['required', 'max:100'],
            // 'customer.customer_types_id' => ['required', 'exists:customer_types,id'],
            // 'customer.email' => ['nullable', 'email','unique:users,email'],
            // 'customer.phone_number'  => ['required','unique:customer_details,phone_number'],
            // 'customer.alt_phone_number'  => ['nullable'],
            // 'customer.gender_id'=>['required'],

            'first_name' => ['required', 'max:100'],
            'last_name' => ['required', 'max:100'],
            'customer_types_id' => ['required', 'exists:customer_types,id'],
            'email' => ['nullable', 'email','unique:users,email'],
            'phone_number'  => ['required','unique:customer_details,phone_number'],
            'alt_phone_number'  => ['nullable'],
            'gender_id'=>['required'],
        ];
    }

    protected function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'status' => false,
            'type'   => 'VALIDATION',
            'errors' => $validator->errors(),
        ], 422));
    }
}
