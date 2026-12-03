<x-admin.inner>
    @php
$params['title'] = 'All Customers';
    @endphp
    <x-admin.breadcrumb :params="$params" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">

                        <div class="card-header">
                            <h3 class="card-title">Customer List</h3>
                            <div class="card-tools">
                                <a href="{{route('admin.masters.customers.create')}}"
                                    class="btn btn-primary text text-light">
                                    <i class="fas fa-plus"></i> Create
                                </a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 30px">#</th>
                                        <th style="width: 60px">First Name</th>
                                        <th style="width: 60px">Last Name</th>
                                        <th style="width: 60px">Phone</th>
                                        <th style="width: 2px">City-State</th>
                                        <th style="width: 10px">Status</th>
                                        <th style="width: 50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($customers as $k => $customer)
                                        <tr>
                                            <td>{{ $customers->firstItem() + $k }}</td>
                                            <td>{{ $customer->first_name }}</td>
                                            <td>{{ $customer->last_name }}</td>
                                            <td>
                                                {{ $customer->customerDetail->phone_number ?? '-' }}
                                            </td>
                                            <td>
                                                @if ($customer->customerAddresses->isNotEmpty())
                                                    {{ $customer->customerAddresses->first()->city }} - {{ $customer->customerAddresses->first()->state }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>
                                                @if ($customer->status == '0')
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.masters.customer.edit', $customer->randomid) }}"  
                                                    class="mx-1" title="Edit Information"
                                                    >
                                                    <i class="fas fa-pen text-primary text"></i>
                                                </a>

                                                <a href="{{ route('admin.masters.customer.addresses', $customer->randomid) }}" 
                                                    class="mx-1" title="Edit Information">
                                                    <i class="fas fa-building text-warning text"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                            <tr>
                                                <td colspan="6">Customer not added yet</td>
                                            </tr>
                                    @endforelse
                                </tbody>
                                
                        </table>
                        <div class="mt-4">
                            {{ $customers->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>


            </div>

        </div>
        </div><!-- /.container-fluid -->
    </section>

</x-admin.inner>