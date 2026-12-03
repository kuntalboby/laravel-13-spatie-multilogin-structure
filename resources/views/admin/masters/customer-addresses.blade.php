<x-admin.inner>
    @php
$params['title'] = 'All Addressses';
    @endphp
    <x-admin.breadcrumb :params="$params" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    @if (session('message'))
                        <div class="alertBox">
                            <p class="text-center text text-{{ session('response') }}">{{ session('message') }}</p>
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
                <div class="col-md-12">
                    <div class="card card-primary card-outline">

                        <div class="card-header">
                            <h3 class="card-title">Address List</h3>
                            <div class="card-tools">
                                <button
                                    type="button"
                                    id="addMoreBtn"
                                    class="btn btn-primary text text-light">
                                    <i class="fas fa-plus"></i> Add More
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                        @php
$address = (object) [
    'email' => $customerDetails->email ?? null,
    'phone_number' => $customerDetails->customerDetail->phone_number ?? null,
    'alt_phone_number' => $customerDetails->customerDetail->alt_phone_number ?? null,
];
                        @endphp
                            <div class="card collapsed-card d-none" id="addMoreForm">
                                
                                <div class="card-header bg-warning">
                                    <h3 class="card-title">Add New Address</h3>
                                
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body" style="display: block;">
                                    <x-admin.customer-address :customerDetails="$address" :customerTypes="$customerTypes" :genders="$genders"
                                        :userSlug="$customerDetails->randomid" />
                                </div>
                            
                            </div>
                            
                            @forelse ($customerDetails->customerAddresses as $key => $address)
                                <div class="card collapsed-card">
                                    <div class="card-header bg-info">
                                        <h3 class="card-title">Address-{{ $key + 1 }} 
                                            @if ($address->is_default == '1')
                                                <span class="ml-2 badge badge-warning p-1">Default</span>
                                            @endif
                                            @if ($address->address_type == 'H')
                                                <span class="ml-2 badge badge-light p-1">Home</span>
                                            @else    
                                                <span class="ml-2 badge badge-primary p-1">Office</span>
                                            @endif
                                        </h3>

                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body" style="display: none;">
                                        <x-admin.customer-address :customerDetails="$address" :customerTypes="$customerTypes" :genders="$genders" :userSlug="$customerDetails->randomid" />
                                    </div>

                                </div>
                                    {{-- <div class="row">
                                        <div class="col-md-12">
                                            <div class="card card-info">
                                                <div class="card-header">
                                                    Address-{{ $key + 1 }}
                                                </div>

                                                    <x-admin.customer-address :customerDetails="$address" :customerTypes="$customerTypes" :genders="$genders" />
                                            </div>
                                        </div>
                                    </div> --}}
                            @empty
                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="alert alert-warning">No address added yet.</p>
                                    </div>
                                </div>
                                
                            @endforelse
                            
                            
                            
                        </div>
                </div>


            </div>

        </div>
        </div><!-- /.container-fluid -->
    </section>
    @push('scripts')
        <script>
            const urlParams = new URLSearchParams(window.location.search);
                const q = urlParams.get('q');
                if(q == 'new'){
                    $('#addMoreForm').removeClass('collapsed-card d-none');
                    $('#addMoreBtn').html('<i class="fas fa-times mr-1"></i>Hide Form');
                }

            $('#addMoreBtn').on('click',function(){


                // $('#addMoreForm').hasClass('d-none') ? $(this).html('<i class="fas fa-times"></i>Hide Form') : $(this).html('<i class="fas fa-plus"></i>Add More');
                if($('#addMoreForm').hasClass('d-none')){
                    $('#addMoreForm').removeClass('collapsed-card d-none');
                     $(this).html('<i class="fas fa-times mr-1"></i>Hide Form');
                }else{
                    $('#addMoreForm').addClass('collapsed-card d-none');
                    $(this).html('<i class="fas fa-plus mr-1"></i>Add More');
                }
            });
        </script>
    @endpush

</x-admin.inner>