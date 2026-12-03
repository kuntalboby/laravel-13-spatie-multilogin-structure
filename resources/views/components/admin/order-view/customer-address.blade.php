@props(['orderAddress'])
<div class="tab-pane fade" id="tab-customer" role="tabpanel">
    <div class="row">

        <!-- Customer -->
        <div class="col-md-5">
            <div class="card card-outline card-primary">
                <div class="card-body box-profile">
                    <div class="text-center">
                        <div class="profile-user-img img-fluid img-circle d-flex align-items-center justify-content-center bg-light"
                            style="width: 100px; height: 100px;">
                            <i class="fas fa-user fa-3x text-secondary"></i>
                        </div>
                    </div>

                    <h3 class="profile-username text-center mt-2">{{$orderAddress->customer->first_name . ' ' . $orderAddress->customer->last_name }}</h3>
                    {{-- <p class="text-muted text-center">Customer ID: #{{42}}</p> --}}

                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b><i class="fas fa-envelope mr-1"></i> Email</b>
                            <span class="float-right">{{ $orderAddress->customerOrderAddress->email }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b><i class="fas fa-phone mr-1"></i> Phone</b>
                            <span class="float-right">+91 {{ $orderAddress->customerOrderAddress->phone_number }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b><i class="fas fa-phone-alt mr-1"></i> Alt. Phone</b>
                            <span class="float-right">+91 {{ $orderAddress->customerOrderAddress->alt_phone_number }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Address -->
        <div class="col-md-7">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Delivery Address</h3>
                    <div class="card-tools">
                        @if ($orderAddress->customerOrderAddress->address_type === 'H')
                            <span class="badge badge-success"><i class="fas fa-home mr-1"></i> Home</span>
                        @else
                            <span class="badge badge-info"><i class="fas fa-building mr-1"></i> Office</span>
                        @endif
                        
                    </div>
                </div>
                <div class="card-body">
                    <address class="mb-3">
                        <strong> {{$orderAddress->customer->first_name . ' ' . $orderAddress->customer->last_name }}</strong><br>
                        {{ $orderAddress->customerOrderAddress->addressline_1 }}
                        <em>Landmark:</em> {{$orderAddress->customerOrderAddress->landmark}}<br>
                        {{$orderAddress->customerOrderAddress->city}}, {{$orderAddress->customerOrderAddress->district}}<br>
                        {{$orderAddress->customerOrderAddress->state}} - <strong>{{$orderAddress->customerOrderAddress->pin}}</strong>
                    </address>

                    <div class="callout callout-warning mb-0">
                        <h6><i class="fas fa-info-circle mr-1"></i> Delivery Instruction</h6>
                        <p class="mb-0">{{ $orderAddress->customerOrderAddress->instruction }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>