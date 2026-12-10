@section('title', 'Manage Order')
<x-admin.inner>
    @php
$params['title'] = 'Manage Order';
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
                        <!-- Paste this INSIDE:  <div class="card card-primary card-tabs"> ... </div>  (static demo data) -->
                        
                        <div class="card-header p-0 pt-1">
                            <ul class="nav nav-tabs" id="order-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="tab-summary-link" data-toggle="pill" href="#tab-summary" role="tab">
                                        <i class="fas fa-file-invoice mr-1"></i> Order Summary
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-items-link" data-toggle="pill" href="#tab-items" role="tab">
                                        <i class="fas fa-box-open mr-1"></i> Items <span class="badge badge-light ml-1">{{ count($order->orderDetails) }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-customer-link" data-toggle="pill" href="#tab-customer" role="tab">
                                        <i class="fas fa-user mr-1"></i> Customer &amp; Address
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-payment-link" data-toggle="pill" href="#tab-payment" role="tab">
                                        <i class="fas fa-rupee-sign mr-1"></i> Payment
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-return-link" data-toggle="pill" href="#tab-return" role="tab">
                                        <i class="fas fa-undo mr-1"></i> Return / Partial Return / Cancel
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-actions-link" data-toggle="pill" href="#tab-actions" role="tab">
                                        <i class="fas fa-tasks mr-1"></i> Status Logs
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="card-body">
                            <div class="tab-content" id="order-tabs-content">
                        
                                <!-- ================= TAB 1 : ORDER SUMMARY ================= -->
                                <x-admin.order-view.summary :orderSummary="$order" :statusMasters="$statusMasters" />
                        
                                <!-- ================= TAB 2 : ITEMS ================= -->
                                <x-admin.order-view.items  :orderItems="$order" />
                        
                                <!-- ================= TAB 3 : CUSTOMER & ADDRESS ================= -->
                                <x-admin.order-view.customer-address  :orderAddress="$order" />
                        
                                <!-- ================= TAB 4 : PAYMENT ================= -->

                               <x-admin.order-view.payment  :orderPayment="$order" />
                                <!-- ================= TAB 4 : Return ================= -->

                               <x-admin.order-view.return :orderItems="$order" />
                                <!-- ================= TAB 4 : Status Logs ================= -->

                               <x-admin.order-view.actions  :orderPayment="$order" />
                        
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <a href="{{route('admin.orders.index')}}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Back</a>
                            <button type="button" onclick="window.print()" class="btn btn-secondary float-right ml-2">
                                <i class="fas fa-print mr-1"></i> Print
                            </button>
                            
                            <a href="javascript:void(0)" class="btn btn-primary float-right" 
                                onclick="downloadInvoice('{{ $order->invoice_number }}')">
                                <i class="fas fa-file-pdf mr-1"></i> Download Invoice
                            </a>
                            <a href="javascript:void(0)" class="btn btn-success float-right mr-1"
                             onclick="confirmOrder('{{ $order->randomid }}')">
                                <i class="fas fa-check-circle mr-1"></i> Confirm Order
                            </a>
                        </div>

                    </div>



                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

    @push('scripts')
                <script src="{{asset('adminassets/dist/js/order.js') }}"></script>
                <script>
                     function confirmOrder(orderSlug) {
                            // alert(orderSlug);
                            if(confirm('Are you want to place order?')){
                                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                                const url = `/admin/orders/${orderSlug}/draft-to-confirm`;
                                    $.ajax({
                                        url: url,
                                        headers: { 'X-XSRF-TOKEN': csrfToken },
                                        beforeSend: function (xhr) {
                                            xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                                        },
                                        type: "POST",
                                        data: { orderSlug },
                                        success: function (getData) {
                                            getData.status ? window.location.reload() : alert('failed to reload');
                                        },
                                        error: function (xhr) {
                                            if (xhr.status === 422) {
                                                let errors = xhr.responseJSON.errors;
                                                let errorList = '';
                                                alert(errors)
                                            } else {
                                                console.error('Unexpected error:', xhr.status);
                                            }
                                        }
                                    });

                                }
                            }
                     function downloadInvoice(invoice_number) {

                            const csrfToken = $('meta[name="csrf-token"]').attr('content');
                            const url = `/admin/orders/${invoice_number}/download-invoice`;

                            $.ajax({
                                url: url,
                                headers: { 'X-XSRF-TOKEN': csrfToken },
                                beforeSend: function (xhr) {
                                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                                },
                                type: "POST",

                                xhrFields: {
                                    responseType: 'blob'
                                },
                                success: function (blob, status, xhr) {
                                    // Trigger browser file download without reloading
                                    const downloadUrl = window.URL.createObjectURL(blob);
                                    const a = document.createElement('a');
                                    a.style.display = 'none';
                                    a.href = downloadUrl;
                                    a.download = `invoice-${invoice_number}.pdf`;

                                    document.body.appendChild(a);
                                    a.click();

                                    window.URL.revokeObjectURL(downloadUrl);
                                    a.remove();
                                },
                                error: function (xhr) {
                                    // Read JSON error message out of the Blob response
                                    if (xhr.response instanceof Blob) {
                                        const reader = new FileReader();
                                        reader.onload = function () {
                                            try {
                                                const getData = JSON.parse(reader.result);
                                                $('#actionBody').before(
                                                    `<div class="col-md-12">
                                            <p class="text text-danger">${getData.msg || 'Failed to generate invoice.'}</p>  
                                        </div>`
                                                );
                                            } catch (e) {
                                                $('#actionBody').before(
                                                    `<div class="col-md-12">
                                            <p class="text text-danger">Server error while generating invoice.</p>  
                                        </div>`
                                                );
                                            }
                                        };
                                        reader.readAsText(xhr.response);
                                    }
                                }
                            });
                        }

                </script>
    @endpush
</x-admin.inner>