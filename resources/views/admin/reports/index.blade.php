@section('title', 'Download Order Report')
<x-admin.inner>
        @php
$params['title'] = 'Download Order Report';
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
                                <h3 class="card-title">Download Order Report in excel</h3>
                            </div>

                            <form
                                id="orderReportGenerateForm"
                                action="{{route('admin.report.generate-order-report')}}"
                                method="post">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group text-center">
                                                        <label for="range">Report Of</label>
                                                        <select name="range" id="range" 
                                                        onchange="showHideDate(event)"
                                                        class="form-control">
                                                            <option value="">All</option>
                                                            @foreach($orderRange as $key => $range)
                                                                <option value="{{ $key }}" {{ old('range') == $key ? 'selected' : '' }}>
                                                                    {{ $range }}
                                                                </option>
                                                            @endforeach
                                                            </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group text-center">
                                                        <label for="status">Status</label>
                                                        <select name="status" id="status" class="form-control">
                                                            <option value="">All</option>
                                                            @foreach($statuses as $status)
                                                                <option value="{{ $status->id }}" {{ old('status') == $status->id ? 'selected' : '' }}>
                                                                    {{ $status->meaning }}
                                                                </option>
                                                            @endforeach 
                                                            </select>
                                                    </div>
                                                </div>
                                                
                                         
                                    </div>
                                    <div class="row customDate d-none">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="order_date_from">From</label>
                                                <input type="date" id="order_date_from" class="form-control" name="order_date_from"
                                                    value="{{ old('order_date_from') }}" placeholder="Order Date"/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="order_date_to">To</label>
                                                <input type="date" id="order_date_to" class="form-control" name="order_date_to"
                                                    value="{{ old('order_date_to') }}" placeholder="Order Date"/>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit"

                                    class="btn btn-primary">Generate Report</button>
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
            </script>
        @endpush    
    
</x-admin.inner>