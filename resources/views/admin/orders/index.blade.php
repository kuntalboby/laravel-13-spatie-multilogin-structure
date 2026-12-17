<x-admin.inner>
    @php
$params['title'] = 'All Orders';
    @endphp
    <x-admin.breadcrumb :params="$params" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">

                        <div class="card-header">
                            <h3 class="card-title">Order List</h3>
                            
                            <div class="card-tools">
                                {{-- <div>
                                    <select id="statusFilter" class="form-control form-control-sm">
                                        <option value="">All statuses</option>
                                        @foreach ($statuses as $s)
                                            <option value="{{ $s->id }}">{{ $s->meaning ?: $s->name }}</option>
                                        @endforeach
                                    </select>                                    
                                </div> --}}
                                <a href="{{route('admin.orders.create')}}" class="btn btn-primary text text-light">
                                    <i class="fas fa-plus"></i> Create
                                </a>
                                
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="modal fade" id="modal-sm">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="order_invoice">..</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                
                                                <div class="col-md-12" id="actionBody">
                                                    <div class="form-group">
                                                        <label for="changed_master_status_id">Update Status*</label>
                                                        <select name="changed_master_status_id"
                                                            id="master_status_id"
                                                        class="form-control">
                                                        @php
                                                            $shortCutOptions = [];

                                                            if (auth()->user()->can('shipped', App\Models\Order::class)) {
                                                                $shortCutOptions[] = 'S';
                                                            }
                                                            if (auth()->user()->can('returned', App\Models\Order::class)) {
                                                                $shortCutOptions[] = 'R';
                                                            }
                                                            if (auth()->user()->can('cancelled', App\Models\Order::class)) {
                                                                $shortCutOptions[] = 'C';
                                                            }
                                                            if (auth()->user()->can('delivered', App\Models\Order::class)) {
                                                                $shortCutOptions[] = 'D';
                                                            }
                                                        @endphp
                                                            <option value="">Select Status</option>
                                                           @forelse ($statuses as $status)
                                                            @if (in_array($status->name, $shortCutOptions))
                                                            <option value="{{ $status->id }}">{{ $status->meaning }}</option>
                                                            @endif
                                                        @empty
                                                                <option value="">Statuses are missing</option>
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="order_update_comment">Commnet (if any)</label>
                                                        <textarea name="comment" rows="3" 
                                                            class="form-control" id="order_update_comment"></textarea>
                                                     </div>
                                                 </div>       
                                            </div>
                                        </div>
                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" id="updateOrderStatus">Update Status</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <button type="button" class="d-none opneStatusModal btn btn-default" data-toggle="modal" data-target="#modal-sm"></button>
                            <table id="ordersTable" class="table table-bordered table-hover w-100">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Customer</th>
                                        <th>Order Date</th>
                                        <th class="text-right">Total</th>
                                        <th width="110">Status</th>
                                        <th width="70">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('cssLinks')
        <link rel="stylesheet" href="{{ asset('adminassets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    @endpush

    @push('scripts')
                <script src="{{ asset('adminassets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
                <script src="{{ asset('adminassets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
                <script>
                    $(function () {
                        const table = $('#ordersTable').DataTable({
                            processing: true,
                            serverSide: true,
                            pageLength: {{ config('app.pagination_count') }},
                            lengthChange: false,
                            searchDelay: 400,
                            order: [[2, 'desc']],                       // newest orders first
                            language: {
                                search: '',
                                searchPlaceholder: 'Search invoice, order no, customer...',
                                zeroRecords: 'No orders match your search',
                            },
                            ajax: {
                                url: "{{ route('admin.orders.index') }}",
                                data: d => { d.status = $('#statusFilter').val(); },
                            },
                            columns: [
                                { data: 'invoice_number', name: 'orders.invoice_number', orderable: false },
                                { data: 'customer', name: 'customer' },                                  // sortable
                                { data: 'order_date', name: 'orders.order_date' },                         // sortable
                                { data: 'total_amount', name: 'orders.total_amount', orderable: false, className: 'text-right' },
                                { data: 'status_badge', name: 'status_badge' },                              // sortable
                                { data: 'action', orderable: false, searchable: false },
                            ],
                        });

                        $('#statusFilter').on('change', () => table.draw());
                    });
                </script>
                <script>
                    $(document).on('click', '.changeOrdStatus', function () {
                        $('#responseModal').remove();
                        $('#order_invoice').text('').removeAttr('invoice');

                        const currentStatus = $(this).data('status-id');
                        const invoiceNumber = $(this).data('order-invoice');

                        $('#order_invoice').text(invoiceNumber).attr('invoice', invoiceNumber);
                        $('#changed_master_status_id option[value="'+ currentStatus +'"]').prop('disabled', true);

                        $('.opneStatusModal').trigger('click');
                    });

                    $(document).on('click', '#updateOrderStatus', function () {
                            const getChangedStatus = $('#master_status_id').val();
                            const statusComment = $('#order_update_comment').val();
                            const invoice_number = $('#order_invoice').attr('invoice');

                            // console.log(getChangedStatus, statusComment , invoice_number);

                            const csrfToken = $('meta[name="csrf-token"]').attr('content');
                            const url = '/admin/orders/update-order-status';
                             $.ajax({
                                url: url,
                                headers: { 'X-XSRF-TOKEN': csrfToken },
                                beforeSend: function (xhr) {
                                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                                },
                                type: "POST",
                                data: { changed_master_status_id: getChangedStatus, comment: statusComment, 
                                        invoice_number: invoice_number },
                                success: function (getData) {
                                        // console.log(getData);
                                        if(getData.status){
                                            window.location.reload();
                                        }else{
                                            $('#actionBody').before(
                                                `<div class="col-md-12">
                                                  <p class="text text-danger">${getData.msg}</p>  
                                                 </div>`
                                            );
                                        }
                                },
                                error: function (xhr) {
                                    let errors = xhr.responseJSON.errors;
                                    let errorList = '';
                                    $.each(errors, function (field, messages) {
                                        errorList += `<li>${messages}</li>`;
                                    });
                                     if (xhr.status === 422) {
                                        $('#actionBody').before(
                                             `<div class="col-md-12">
                                                  <p class="text text-danger">Something went wrong . ${errorList}</p>  
                                                 </div>`
                                         );
                                     } else {

                                        $('#actionBody').before(
                                             `<div class="col-md-12">
                                                  <p class="text text-danger">Something went wrong . ${errorList}</p>  
                                            </div>`
                                         );
                                     }
                                 }   

                        });



                    });

        function downloadInvoice(invoice_number){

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