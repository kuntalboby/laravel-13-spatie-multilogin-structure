@props(['customerTypes', 'genders', 'customerDetails'])
<form id="controlCustomerForm"
    action="{{ route('admin.masters.customers.store') }}"
 method="post">
    {{-- @csrf --}}
    <div class="card-body">       

        <div class="row">
            {{-- form --}}
            <div class="card-body">

                <div class="row d-none" id="errorContainer">
                        <ul id="orderErrors"></ul>
                </div>

                <div class="row">
                    <div class="col-md-2">

                        <div class="form-group">
                            <label for="group">Group</label>
                            <select class="form-control" id="customer_types_id" name="customer_types_id">
                                @forelse ($customerTypes as $customerType)
                                    <option 
                                    @if (!empty($customerDetails->customerDetail) && $customerDetails->customerDetail->customer_types_id == $customerType->id) selected @endif
                                    value="{{ $customerType->id }}">{{ $customerType->name }}</option>
                                @empty
                                @endforelse

                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">

                        <div class="form-group">
                            <label for="customer_types_id">Gender</label>
                            <select class="form-control" id="gender_id" name="gender_id">
                                @foreach ($genders as $gender)
                                    <option 
                                    
                                    @if (!empty($customerDetails) && $customerDetails->gender_id == $gender->id) checked @endif
                                    value="{{ $gender->id }}"
                                    >{{ $gender->name }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text"
                            value="{{ old('first_name', $customerDetails->first_name ?? '') }}"
                            id="first_name" class="form-control" name="first_name"
                                placeholder="First name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" 
                             value="{{ old('last_name', $customerDetails->last_name ?? '') }}"
                            id="last_name" class="form-control" name="last_name"
                                placeholder="Last name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" 
                             value="{{ old('email', $customerDetails->email ?? '') }}"
                            id="email" class="form-control" name="email" placeholder="Email">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="phone_number">Phone Number*</label>
                            <input type="number" 
                             value="{{ old('phone_number', isset($customerDetails->customerDetail) ? $customerDetails->customerDetail->phone_number : '') }}"
                            id="phone_number" class="form-control" name="phone_number"
                                placeholder="Phone no" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="alt_phone_number">Alt Phone Number</label>
                            <input type="text" 
                             value="{{ old('alt_phone_number', isset($customerDetails->customerDetail) ? $customerDetails->customerDetail->alt_phone_number : '') }}"
                            id="alt_phone_number" class="form-control" name="alt_phone_number"
                                placeholder="Phone no">
                        </div>
                    </div>
                </div>
                           

            </div>

            {{-- end --}}
        </div>


    </div>
    <!-- /.card-body -->

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" id="cartCustomerBtn">Create</button>
    </div>
</form>