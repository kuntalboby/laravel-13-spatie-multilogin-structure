<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CartCutomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void{
    $this->merge([
        'is_default' => $this->is_default ?? '0',
    ]);
}
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'max:100'],
            'last_name' => ['required', 'max:100'],
            'email' => ['nullable', 'email'],
            'order_date' => ['required', 'date'],
            'phone_number'  => ['required'],
            'alt_phone_number'  => ['nullable'],
            'city' => ['required'],
            'district' => ['required'],
            'pin'=>['required','integer','digits:6'],
            'state' => ['required'],
            'address_type'=>['required'],
            'is_default'=>['nullable','in:0,1'],
            'gender_id'=>['required'],
            'addressline_1'=>['required'],
            'landmark'=>['nullable'],
            'instruction'=>['nullable'],
            'sessionId'=>['required']
        ];
    }
}
