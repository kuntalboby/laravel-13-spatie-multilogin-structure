<x-admin.inner>
    @php
$params['title'] = 'Edit :' . $customerDetails->first_name;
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

                                <li class="nav-item active nav-link active">
                                    <a class="switchTabs tab-2 nav-link" href="javascript:void(0);"
                                        aria-controls="custom-tabs-five-customer" id="customer"
                                        aria-selected="false">Information</a>
                                </li>

                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="custom-tabs-five-tabContent">
                                {{-- Customer sec --}}
                                <div class="tab-pane fade orderStep show active" id="orderStep-2" role="tabpanel"
                                    aria-labelledby="custom-tabs-five-customer-tab">
                                    <div class="overlay-wrapper">
                                        @php $date = 'N' @endphp
                                        <x-admin.customer-form 
                                        :date="$date"  
                                        :customerTypes="$customerTypes"
                                        :genders="$genders"
                                        :customerDetails="$customerDetails"
                                        />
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