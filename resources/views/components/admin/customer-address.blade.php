@props(['customerTypes', 'genders', 'customerDetails', 'userSlug'])
@php
// echo '<pre></pre>'.print_r($customerDetails);
@endphp
<form class="addUpdateCustomerAddress" 
action="{{ route('admin.masters.customer.create-update-address', [$userSlug, $customerDetails->slug ?? '']) }}"
method="post">
    @method('PUT')
    @csrf

    <div class="card-body">       
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email_{{ $customerDetails->slug ?? '' }}">Billing Email*</label>
                    <input type="text" value="{{ old('email', $customerDetails->email ?? '') }}"
                        id="city_{{ $customerDetails->slug ?? '' }}" class="form-control" name="email" placeholder="Billing Email" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="phone_number_{{ $customerDetails->slug ?? '' }}">Phone Number*</label>
                    <input type="number" value="{{ old('phone_number', $customerDetails->phone_number ?? '') }}"
                        id="phone_number_{{ $customerDetails->slug ?? '' }}" class="form-control" name="phone_number" placeholder="Phone number" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="alt_phone_number_{{ $customerDetails->slug ?? '' }}">Alternative Phone Number</label>
                    <input type="text" value="{{ old('alt_phone_number', $customerDetails->alt_phone_number ?? '') }}"
                        id="alt_phone_number_{{ $customerDetails->slug ?? '' }}" class="form-control" name="alt_phone_number" placeholder="Alternative Phone Number">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="city_{{ $customerDetails->slug ?? '' }}">City*</label>
                    <input type="text" value="{{ old('city', $customerDetails->city ?? '') }}" id="city_{{ $customerDetails->slug ?? '' }}"
                        class="form-control" name="city" placeholder="City" required>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label for="district_{{ $customerDetails->slug ?? '' }}">District*</label>
                    <input type="text" id="district_{{ $customerDetails->slug ?? '' }}"
                    value="{{ old('district', $customerDetails->district ?? '') }}"
                    class="form-control" name="district" placeholder="District" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pin_{{ $customerDetails->slug ?? '' }}">PIN*</label>
                    <input type="number" value="{{ old('pin', $customerDetails->pin ?? '') }}" maxlength="6" id="pin_{{ $customerDetails->slug ?? '' }}"
                        class="form-control" name="pin" placeholder="pin" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="state_{{ $customerDetails->slug ?? '' }}">State*</label>
                    <input type="text" value="{{ old('state', $customerDetails->state ?? '') }}" id="state_{{ $customerDetails->slug ?? '' }}" class="form-control"
                        name="state" placeholder="state" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="address_type_{{ $customerDetails->slug ?? '' }}">Address Type</label>
                    <div class="custom-control custom-checkbox">
                        <div class="float-left">
                            <input class="custom-control-input" name="address_type" value="H" type="radio" id="address_type_H_{{ $customerDetails->slug ?? '' }}" 
                            @if(
    !empty($customerDetails->address_type) && $customerDetails->address_type == 'H'
    || empty($customerDetails->address_type)
) checked @endif
                            />
                            <label for="address_type_H_{{ $customerDetails->slug ?? '' }}" class="custom-control-label">Home</label>
            
                        </div>
                        <div class="float-right">
                            <input class="custom-control-input" @if (
    !empty($customerDetails->address_type) && $customerDetails->address_type ==
    'W'
) checked @endif
                            name="address_type" value="W" type="radio"
                            id="address_type_W_{{ $customerDetails->slug ?? '' }}" />
                            <label for="address_type_W_{{ $customerDetails->slug ?? '' }}" class="custom-control-label">Office</label>
                        </div>
            
            
                    </div>
            
                </div>
            </div>
            
            
            <div class="col-md-3">
                <div class="form-group text-center">
                    <label for="is_default_{{ $customerDetails->slug ?? ''}}">Default Address?</label>
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" name="is_default" value="1" type="checkbox" id="is_default_{{ $customerDetails->slug ?? '' }}" 
                        @if(
                            !empty($customerDetails->is_default) && $customerDetails->is_default == '1'
                            ) checked @endif />
                        <label for="is_default_{{ $customerDetails->slug ?? ''}}" class="custom-control-label">Yes</label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="addressline_1_{{ $customerDetails->slug ?? '' }}">Address*</label>
                    <textarea name="addressline_1" id="addressline_1_{{ $customerDetails->slug ?? '' }}" class="form-control" rows="3"
                        placeholder="Address">{{ old('addressline_1', $customerDetails->addressline_1 ?? '') }}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="landmark_{{ $customerDetails->slug ?? '' }}">Landmark</label>
                    <textarea name="landmark" id="landmark_{{ $customerDetails->slug ?? '' }}" placeholder="Mension land mark if any" class="form-control"
                        rows="3">{{ old('landmark', $customerDetails->landmark ?? '') }}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="instruction_{{ $customerDetails->slug ?? '' }}">Instruction</label>
                    <textarea class="form-control" name="instruction" id="instruction_{{ $customerDetails->slug ?? '' }}" rows="3"
                        placeholder="Write any additional Information">{{ old('instruction', $customerDetails->instruction ?? '') }}</textarea>
                </div>
            </div>
            
        </div>


    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" id="cartCustomerBtn">Save Address</button>
    </div>
</form>