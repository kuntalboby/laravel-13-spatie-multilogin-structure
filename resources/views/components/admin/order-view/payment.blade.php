@props(['orderPayment'])
<div class="tab-pane fade" id="tab-payment" role="tabpanel">
    <div class="row">
        <div class="col-md-6 offset-md-6">
            <p class="lead">Amount Summary</p>
            <div class="table-responsive">
                <table class="table">
                    @php    
                            $sumOfItemsPrice =0;
                        foreach ($orderPayment->orderDetails as $key => $spCal) {
                                         $sumOfItemsPrice += $spCal->selling_price * $spCal->quantity;
                        }
                            // $sumOfItemsPrice = collect($orderPayment->orderDetails)->sum('selling_price');
                            $gstAdded = $sumOfItemsPrice * $orderPayment->extra_gst / 100;
                            $discountedAmount = $sumOfItemsPrice * $orderPayment->discount_percentage / 100;
                    @endphp
                    <tbody>
                        <tr>
                            <th style="width: 55%">Items Subtotal</th>
                            <td class="text-right">₹ {{ $sumOfItemsPrice}}</td>
                        </tr>
                        <tr>
                            <th>Discount ({{ $orderPayment->discount_percentage }})</th>
                            <td class="text-right text-danger">− ₹ {{$discountedAmount}}</td>
                        </tr>
                        
                        <tr>
                            <th>Coupon <span class="badge badge-success ml-1">-</span></th>
                            <td class="text-right text-danger">− ₹ 0</td>
                        </tr>
                        <tr>
                            <th>Extra GST</th>
                            <td class="text-right">+ ₹ {{ $gstAdded }}</td>
                        </tr>
                        <tr>
                            <th>Delivery Charges</th>
                            <td class="text-right">+ ₹ {{  $orderPayment->delivery_charges }}</td>
                        </tr>
                        <tr class="bg-light">
                            <th class="h5">Grand Total</th>
                            <td class="text-right h5 text-success"><strong>₹ {{  $orderPayment->total_amount }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>