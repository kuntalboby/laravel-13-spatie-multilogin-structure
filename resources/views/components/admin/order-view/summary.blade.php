@props(['orderSummary'])
<div class="tab-pane fade show active" id="tab-summary" role="tabpanel">

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-hashtag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Order No.</span>
                    <span class="info-box-number">{{ $orderSummary->order_number }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Invoice No.</span>
                    <span class="info-box-number">{{ $orderSummary->invoice_number }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-calendar-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Order Date</span>
                    <span class="info-box-number" style="font-size: 1rem;">{{ \Carbon\Carbon::parse($orderSummary->order_date)->format('d M Y') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-wallet"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Amount</span>
                    <span class="info-box-number">₹ {{ $orderSummary->total_amount }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <table class="table table-sm table-bordered table-striped">
                <tbody>
                    <tr>
                        <th style="width: 40%">Order ID</th>
                        <td>#{{ $orderSummary->id }}</td>
                    </tr>
                    
                    <tr>
                        <th>Status</th>
                        <td><span class="badge badge-info p-2">
                        {{ $orderSummary->statusMaster->meaning }}
                        </span></td>
                    </tr>
                    <tr>
                        <th>Placed By</th>
                        <td>
                            @if ($orderSummary->invendotryUser->id === Auth::id())
                                Self
                            @else
                                {{  $orderSummary->invendotryUser->first_name. ' '. $orderSummary->invendotryUser->last_name }}
                            @endif
                        </td>
                    </tr>
                    {{-- <tr>
                        <th>Record</th>
                        <td><span class="badge badge-success">Active</span></td>
                    </tr> --}}
                </tbody>
            </table>
        </div>

        {{-- <div class="col-md-6">
            <div class="callout callout-info">
                <h5><i class="fas fa-comment-dots mr-1"></i> Order Comment</h5>
                <p class="mb-0">Please deliver between 10 AM and 6 PM.</p>
            </div>
            <div class="callout callout-success">
                <h5><i class="fas fa-tags mr-1"></i> Coupon Applied</h5>
                <p class="mb-0"><strong>WELCOME100</strong> — saved ₹ 100.00</p>
            </div>
        </div> --}}
    </div>
</div>