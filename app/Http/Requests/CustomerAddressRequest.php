<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CustomerAddressRequest extends FormRequest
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
               $routeParam = $this->route('user') ?? $this->route('userSlug');

                $user = $routeParam instanceof User
                    ? $routeParam
                    : ($routeParam ? User::where('randomid', $routeParam)->first() : null);
                $customerDetailId = $user?->customerDetail?->id;

        return [
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'phone_number' => [
                'required',
                 Rule::unique('customer_details', 'phone_number')->ignore($customerDetailId),
            ],
            'alt_phone_number'  => ['nullable'],
            'city' => ['required'],
            'district' => ['required'],
            'pin'=>['required','integer','digits:6'],
            'state' => ['required'],
            'address_type'=>['required','in:"H","W"'],
            'is_default'=>['nullable','in:0,1'],
            'addressline_1'=>['required'],
            'landmark'=>['nullable'],
            'instruction'=>['nullable'],
        ];
    }
    //  protected function failedValidation(Validator $validator)
    // {
    //     // Option A: Inspect/dump errors immediately while debugging
    //     // dd($validator->errors()->toArray());

    //     // Option B: Return a custom JSON response (great for AJAX forms)
    //     throw new HttpResponseException(
    //         response()->json([
    //             'status'  => false,
    //             'message' => 'Validation failed',
    //             'errors'  => $validator->errors(),
    //         ], 422)
    //     );
    // }
}
