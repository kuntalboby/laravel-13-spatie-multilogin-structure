@section('title', 'Download Stock Report')
<x-admin.inner>
    @php
$params['title'] = 'Download Stock Report';
    @endphp
    <x-admin.breadcrumb :params="$params" />
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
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
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Download Stock Report in excel</h3>
                        </div>

                        <form id="orderReportGenerateForm" action="{{route('admin.report.generate-stock-report')}}"
                            method="post">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group text-center">
                                            <label for="range">Report Of</label>
                                            <select name="range" id="range" onchange="showHideDate(event)" class="form-control">
                                                <option value="0">All</option>
                                                @foreach($durations as $key => $range)
                                                    <option value="{{ $key }}" {{ old('range') == $key ? 'selected' : '' }}>
                                                        {{ $range }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group text-center">
                                            <label for="product_id">Select Product</label>
                                            <select name="product_id" id="product_id"
                                                onchange="getProductVariants(this.value)"
                                                class="form-control">
                                                <option value="0">All Products</option>
                                                @foreach($products as $key => $product)
                                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }}[{{ $product->category->name }}][{{ $product->brand->name }}]
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group text-center">
                                            <label for="product_price_id">Select Product Variants</label>
                                            <select name="product_price_id" id="product_price_id" class="form-control">
                                                <option value="">All Variants</option>
                                            </select>
                                        </div>
                                    </div>

                                    


                                </div>
                                <div class="row customDate d-none">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="order_date_from">From</label>
                                            <input type="date" id="order_date_from" class="form-control"
                                                name="order_date_from" value="{{ old('order_date_from') }}"
                                                placeholder="Order Date" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="order_date_to">To</label>
                                            <input type="date" id="order_date_to" class="form-control"
                                                name="order_date_to" value="{{ old('order_date_to') }}"
                                                placeholder="Order Date" />
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Generate Report</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->


                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    @push('scripts')
        <script src="{{asset('adminassets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
        <script src="{{asset('adminassets/plugins/jquery-validation/additional-methods.min.js') }}"></script>


        <script>
            $('#orderReportGenerateForm').validate({
                rules: {
                    order_date_from: {
                        required: function (element) {
                            return $(element).is(":visible");
                        }
                    },
                    order_date_to: {
                        required: function (element) {
                            return $(element).is(":visible");
                        }
                    }

                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });
            function showHideDate(event) {
                const selectedValue = event.target.value;
                const customDateDiv = document.querySelector('.customDate');
                if (selectedValue == '6') {
                    customDateDiv.classList.remove('d-none');
                } else {
                    customDateDiv.classList.add('d-none');
                }

            }
            function getProductVariants(productId) {
                const productPriceSelect = document.getElementById('product_price_id');
                productPriceSelect.innerHTML = '<option value="">All Variants</option>'; // Clear existing options

                if (productId == 0) {
                    // If "All Products" is selected, no need to fetch variants
                    return;
                }

                 const url = '/admin/report/product-variants'; // Replace with your actual route
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const params = { product_id: productId };
                    $.ajax({
                    url: url,
                    headers: { 'X-XSRF-TOKEN': csrfToken },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                    },
                    type: "POST",
                    data: { search: params },
                    success: function (getData) {
                        if (getData.status) {
                            let productVariants = getData.variants;

                             productVariants && productVariants.forEach(function (variant) {
                                const option = document.createElement('option');
                                option.value = variant.id;
                                const variantName = variant.product.name+'-'+variant.brand_size.size+'-'+variant.color.name+'-'+variant.product.brand.name+'['+variant.product.gender.name+']' ;
                                option.textContent = variantName;
                                productPriceSelect.appendChild(option);
                                });
                            } else {
                                console.error('Error fetching product variants:', getData.message);
                            }
                        }, 
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', status, error);            

                        }   
                    });
            }
        </script>
    @endpush

</x-admin.inner>