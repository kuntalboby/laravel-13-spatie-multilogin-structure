<x-admin.inner>
    @php
$params['title'] = 'Customers Addresses';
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

                                <li class="nav-item nav-link switchTabs" id="tab-1" onclick="switchingTabs(1);">
                                    <a class="switchTabs tab-1 nav-link" href="javascript:void(0);"
                                        aria-controls="custom-tabs-five-customer" id="customer"
                                        aria-selected="false">Information</a>
                                </li>
                                <li class="nav-item nav-link active switchTabs" id="tab-2" onclick="switchingTabs(2);">
                                    <a class="switchTabs tab-2 nav-link" href="javascript:void(0);" aria-controls="custom-tabs-five-addresses"
                                        id="addresses" aria-selected="true">Address</a>
                                </li>

                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="custom-tabs-five-tabContent">
                                {{-- Customer sec --}}
                                <div class="tab-pane fade orderStep" id="orderStep-1" role="tabpanel"
                                    aria-labelledby="custom-tabs-five-customer-tab">
                                    <div class="overlay-wrapper">

                                        <x-admin.customer-form :customerDetails="$customerDetails"
                                            :customerTypes="$customerTypes" :genders="$genders" />
                                    </div>
                                </div>
                                {{-- end --}}

                            </div>


                            {{-- addresses --}}
                                <div class="tab-content" id="custom-tabs-five-tabContent">
                                    {{-- Customer sec --}}
                                    <div class="tab-pane fade orderStep show active" id="orderStep-2" role="tabpanel"
                                        aria-labelledby="custom-tabs-five-addresses-tab">
                                        <div class="overlay-wrapper">
                                
                                            <x-admin.customer-address :customerDetails="$customerDetails"
                                            :customerTypes="$customerTypes" :genders="$genders" />
                                        </div>
                                    </div>
                                    {{-- end --}}
                                
                                </div>
                            {{-- end --}}
                        </div>

                    </div>



                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
</x-admin.inner>