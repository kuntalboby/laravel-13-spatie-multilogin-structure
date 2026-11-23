@props(['customerTypes', 'genders'])
<form id="customerForm" method="post">
    {{-- @csrf --}}
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="">
                            <select class="form-control" id="customerType">
                                    <option value="0">All</option>
                                @forelse ($customerTypes as $customerType)
                                    <option value="{{ $customerType->id }}">{{ $customerType->name }}</option>
                                @empty
                                @endforelse
                                
                            </select>
                        </span>
                    </div>
                    <input type="text" name="name" data-for="" class="form-control searchCustomer" 
                        id="search_customer"
                        placeholder="Search by customer Name/ Phone no , email , pincode *">
                </div>
                <ul id="customerSuggestionList" role="button" class="list-unstyled">
                </ul>
            </div>
        </div>
        <div class="row">
            {{-- form --}}
                
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-2">
                                    
                                    <div class="form-group">
                                        <label for="group">Group</label>
                                            <select class="form-control" id="customer_types_id" name="customer_types_id">
                                                <option value="0">No Group</option>
                                                @forelse ($customerTypes as $customerType)
                                                    <option value="{{ $customerType->id }}">{{ $customerType->name }}</option>
                                                @empty
                                                @endforelse

                                            </select>
                                     </div>
                                </div>        
                               
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="order_date">Date *</label>
                                        <input type="date" id="order_date" class="form-control" 
                                        name="order_date" placeholder="Selling Date*" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                
                                    <div class="form-group">
                                        <label for="gender_id">Gender</label>
                                        <select class="form-control" id="gender_id" name="gender_id">
                                            @foreach ($genders as $gender)
                                                 <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                            @endforeach
                                
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="first_name">First Name *</label>
                                        <input type="text" id="first_name" 
                                         class="form-control" 
                                            name="first_name" 
                                            placeholder="First name" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="last_name">Last Name *</label>
                                        <input type="text" id="last_name" class="form-control" 
                                        name="last_name" placeholder="Last name" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" class="form-control" 
                                        name="email" placeholder="Email">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="phone_number">Phone Number*</label>
                                        <input type="number" id="phone_number" class="form-control"
                                         name="phone_number" placeholder="Phone no" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="alt_phone_number">Alt Phone Number</label>
                                        <input type="text" id="alt_phone_number"
                                         class="form-control" name="alt_phone_number" placeholder="Phone no">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="city">City*</label>
                                        <input type="text" id="city" class="form-control" name="city"
                                         placeholder="City" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="district">District*</label>
                                        <input type="text" id="district" class="form-control" name="district" placeholder="district" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="pin">PIN*</label>
                                        <input type="number" maxlength="6" id="pin" class="form-control" 
                                        name="pin" placeholder="pin" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="state">State*</label>
                                        <input type="text" id="state" class="form-control" 
                                        name="state" placeholder="state" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="address_type">Address Type</label>
                                        <div class="custom-control custom-checkbox">
                                            <div class="float-left">
                                                <input class="custom-control-input" name="address_type" value="H" type="radio" id="address_type_H"
                                                    checked />
                                                <label for="address_type_H" class="custom-control-label">Home</label>
                                
                                            </div>
                                            <div class="float-right">
                                                <input class="custom-control-input" name="address_type" value="W" type="radio" id="address_type_W" />
                                                <label for="address_type_W" class="custom-control-label">Office</label>
                                            </div>
                                
                                
                                        </div>
                                
                                    </div>
                                </div>
                                
                                
                                <div class="col-md-3">
                                    <div class="form-group text-center">
                                        <label for="is_default">Default Address?</label>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" name="is_default" value="1" type="checkbox" id="is_default" checked />
                                            <label for="is_default" class="custom-control-label">Yes</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="addressline_1">Address*</label>
                                        <textarea 
                                            name="addressline_1"
                                             id="addressline_1" 
                                             class="form-control"
                                             rows="3"
                                             placeholder="Address"
                                             ></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="landmark">Landmark</label>
                                        <textarea name="landmark" 
                                        id="landmark" 
                                        placeholder="Mension land mark if any"
                                        class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="instruction">Instruction</label>
                                        <textarea class="form-control" name="instruction" id="instruction" rows="3"
                                            placeholder="Write any additional Information"></textarea>
                                    </div>
                                </div>
                                
                                
                                
                                
                            </div>

                        </div>
                       
            {{-- end --}}
        </div>


    </div>
    <!-- /.card-body -->

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" id="cartCustomerBtn">Checkout</button>
    </div>
</form>