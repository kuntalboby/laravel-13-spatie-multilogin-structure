@section('title', 'Place Order')
<x-admin.inner>
        @php
$params['title'] = 'Place Order';
        @endphp
        <x-admin.breadcrumb :params="$params" />
        <section class="content">
            <div class="container-fluid">
                
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <div class="alertBox py-1 mb-2" id="response"></div>
                        <div>
                            @if (session('message'))
                                <div class="alertBox">
                                    <p class="text-center text text-{{session('response')}}">{{session('message')}}</p>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <!-- general form elements -->




                        <div class="card card-primary card-tabs">
                            <div class="card-header p-0 pt-1">
                                <ul class="nav nav-tabs" id="custom-tabs-five-tab" role="tablist">

                                    <li class="nav-item">
                                        <a class="switchTabs tab-1 nav-link active"
                                            onclick="switchTabs(1)"
                                            id="cart"
                                            href="javascript:void(0);" aria-controls="custom-tabs-five-cart"
                                            aria-selected="true">Cart</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="switchTabs tab-2 nav-link"
                                            onclick="switchTabs(2)"
                                            href="javascript:void(0);" 
                                            aria-controls="custom-tabs-five-customer"
                                            id="customer"
                                            aria-selected="false">Customer</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="switchTabs tab-3 nav-link" 
                                            onclick="switchTabs(3)"
                                            href="javascript:void(0);" 
                                            aria-controls="custom-tabs-five-summary"
                                            id="summary"
                                            aria-selected="false">Summary</a>
                                    </li>


                                </ul>
                            </div>
                                <div class="card-body">
                                    <div class="tab-content" id="custom-tabs-five-tabContent">
                                        <div class="tab-pane fade orderStep show active" id="orderStep-1" role="tabpanel"
                                            aria-labelledby="custom-tabs-five-cart-tab">
                                            <div class="overlay-wrapper">
                                                <x-admin.order-segments.product-form />
                                               </div>
                                        </div>


                                        {{-- Customer sec --}}
                                        <div class="tab-pane fade orderStep" id="orderStep-2"
                                             role="tabpanel"
                                            aria-labelledby="custom-tabs-five-customer-tab">
                                            <div class="overlay-wrapper">
                                                <x-admin.order-segments.customer-form
                                                :customerTypes="$customerTypes"
                                                :genders="$genders"
                                                :customers="$customers"
                                                />
                                            </div>
                                        </div>
                                        {{-- end --}}
                                        {{-- summary --}}
                                        <div class="tab-pane fade orderStep" id="orderStep-3" role="tabpanel"
                                            aria-labelledby="custom-tabs-five-summary-tab">
                                            <div class="overlay-wrapper">
                                                <x-admin.order-segments.order-summary />
                                            </div>
                                        </div>
                                        {{-- end --}}
                                     </div>
                                 </div>

                            </div>



                    </div>

                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        
    @push('scripts')
        <script src="{{asset('adminassets/dist/js/order.js') }}"></script>
    @endpush
</x-admin.inner>