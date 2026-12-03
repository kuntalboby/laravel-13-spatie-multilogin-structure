<div class="row" id="emptyCart">
    <div class="col-md-12">
        <p class="alert alert-warning text-center text-black">Please select products & customer details.</p>
    </div>
</div>
<div class="row d-none" id="showFinalDetails">
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="card shadow-none border">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Cart Items</h3>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap align-middle mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 80px;">Image</th>
                            <th>Product Name & SKU</th>
                            <th>Price</th>
                            <th style="width: 130px;">Quantity</th>
                            <th>Subtotal</th>
                            <th class="text-center" style="width: 60px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemLoop"></tbody>
                </table>
            </div>

            <!-- Cart Summary Footer -->
        <!-- Cart Summary Footer -->
        <div class="card-footer">
            <div class="row align-items-center">
        
                <!-- Left Button -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <a href="javascript:void(0);" class="btn btn-default btn-sm" onclick="switchTabs(1);">
                        <i class="fas fa-arrow-left mr-1"></i> Add More
                    </a>
                </div>
        
                <!-- Right Side: Shipping Charges & Grand Total -->
                <div class="col-md-8">
                    <div class="d-flex flex-wrap justify-content-md-end align-items-center">
        
                        <!-- Shipping Charges Field -->
                        <div class="d-flex align-items-center mr-md-4 mb-2 mb-sm-0">
                            <label for="delivery_charges" class="text-muted small font-weight-bold mb-0 mr-2 text-nowrap">
                                Shipping Charges (if any):
                            </label>
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>
                                <input type="number" id="delivery_charges" name="delivery_charges" class="form-control text-right"
                                    value="0.00" min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
        
                        <!-- Grand Total (Extreme Right) -->
                        <div class="text-right border-left pl-md-4">
                            <span class="text-muted small d-block">Grand Total</span>
                            <span class="h4 font-weight-bold text-success mb-0" id="grand_total">₹0</span>
                        </div>
        
                    </div>
                </div>
        
            </div>
        </div>
        </div>

        {{-- Payment Information --}}

        <div class="card shadow-none border">
            <div class="card-header" style="background: #248b92">
                <h3 class="card-title font-weight-bold">Payment Information</h3>
            </div>
            <form 
                id="paymentForm"
            >
                <div class="row p-5">
                    <div class="col-md-12">
                        <select
                            id="payment_method"
                            class="form-control"
                            name="payment_method"
                        >
                            <option value="pay_later">Pay Later</option>
                            <option value="down_payment">Down Payment</option>
                            <option value="paid">Paid</option>
                            <option value="cheque">Cheque</option>
                            <option value="demand_draft">Demand Draft</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-2">
                        <textarea 
                            class="form-control"
                            id="payment_information"
                            name="payment_information"
                            placeholder="Payment information if any..."
                        ></textarea>
                    </div>
                </div>
            </form>
            
        </div>

        {{-- end --}}
    </div>

    <!-- RIGHT PART: COL-3 (Shipping Details Form) -->
    <div class="col-lg-4">
        <div class="card card-secondary card-outline shadow-none border">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-shipping-fast mr-1"></i> Shipping Details
                </h3>
            </div>

            <form method="POST">
                <div class="card-body p-3">

                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label for="ship_name" class="small font-weight-bold mb-1">First Name <span class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_first_name" name="ship_first_name"
                                placeholder="First Name" required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label for="ship_name" class="small font-weight-bold mb-1">Last Name <span class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_last_name" name="ship_last_name"
                                placeholder="Lasrt Name" required>
                        </div>

                     </div>
                    

                    <div class="form-group mb-2">
                        <label for="ship_email" class="small font-weight-bold mb-1">Email </label>
                        <input readonly type="email" class="form-control form-control-sm" id="ship_email" name="ship_email"
                            placeholder="Enter email" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label for="ship_phone" class="small font-weight-bold mb-1">Phone <span
                                    class="text-danger">*</span></label>
                            <input readonly type="number" maxlength="10" class="form-control form-control-sm" id="ship_phone_number" name="ship_phone_number"
                                placeholder="10-digit mobile number" required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label for="ship_phone" class="small font-weight-bold mb-1">Alternative Phone</label>
                            <input readonly type="number" maxlength="15" class="form-control form-control-sm" id="ship_alt_phone_number"
                                name="ship_alt_phone_number" placeholder="Alternative mobile number" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label for="ship_city" class="small font-weight-bold mb-1">City <span class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_city" name="ship_city" placeholder="City/Town"
                                required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label for="ship_pin" class="small font-weight-bold mb-1">PIN Code <span
                                    class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_pin" name="ship_pin"
                                placeholder="PIN" maxlength="6" required>
                        </div>
                        
                    </div>

                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label for="ship_state" class="small font-weight-bold mb-1">State <span class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_state" name="ship_state" placeholder="State"
                                required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label for="ship_district" class="small font-weight-bold mb-1">District
                                <span class="text-danger">*</span></label>
                            <input readonly type="text" class="form-control form-control-sm" id="ship_district" name="ship_district"
                                placeholder="District" required>
                        </div>
                        
                    </div>

                    <div class="form-group mb-2">
                        <label for="ship_address" class="small font-weight-bold mb-1">Address<span
                                class="text-danger">*</span></label>
                        <textarea readonly class="form-control form-control-sm" id="ship_addressline_1" name="ship_addressline_1" rows="2"
                            placeholder="House No, Street, Area" required></textarea>
                    </div>

                    <div class="form-group mb-2">
                        <label for="ship_landmark" class="small font-weight-bold mb-1">Landmark</label>
                        <input readonly type="text" class="form-control form-control-sm" id="ship_landmark" name="ship_landmark"
                            placeholder="Near temple, school, etc.">
                    </div>
                    <div class="form-group mb-2">
                        <label for="ship_instruction" class="small font-weight-bold mb-1">Any Instruction</label>
                        <input readonly type="text" class="form-control form-control-sm" id="ship_instruction" name="ship_landmark"
                            placeholder="Near temple, school, etc.">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label for="ship_state" class="small font-weight-bold mb-1">Address Type <span class="text-danger">*</span></label>
                            <span class="form-control" id="ship_address_type">Home</span>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label for="ship_district" class="small font-weight-bold mb-1">Mark as Default? <span class="text-danger">*</span>
                            <span class="form-control" id="ship_is_default"></span>
                        </div>
                    
                    </div>

                </div>

                
            </form>
            <div class="card-body d-none" id="errorContainer">
                <div class="alert alert-danger">
                    <ul id="orderErrors" class="orderErrors"></ul>
                </div>
            </div>
            <div class="card-footer p-3">

                <button type="button" class="btn btn-success btn-block font-weight-bold submitOrder" onclick="orderAction('S');">
                    <i class="fas fa-check-circle mr-1"></i> <span id="order_S">Place Order</span>
                </button>
                <button type="button" class="btn btn-warning btn-block font-weight-bold submitOrder" onclick="orderAction('D');">
                    <i class="fas fa-drafting-compass mr-1"></i> <span id="order_D">Make Draft</span>
                </button>
            </div>
        </div>
    </div>

</div>
