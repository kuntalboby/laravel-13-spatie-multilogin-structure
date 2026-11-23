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
    @endpush
</x-admin.inner>