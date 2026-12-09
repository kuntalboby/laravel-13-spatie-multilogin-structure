@section('title', 'Dashboard')
<x-admin.inner>
    @php
$params['title'] = 'Welcome ' . auth()->user()->first_name . ' ' . auth()->user()->last_name;
    @endphp
    <x-admin.breadcrumb :params="$params" />
        <section class="content">
            <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box" style="background: {{ $dahsboardStatus['pending_orders']->first()->statusMaster->color ?? '#17a2b8' }}; color: #000;">
                            <div class="inner">
                                <h3>{{ $dahsboardStatus['pending_orders']->count() }}</h3>
                                <p>Pending Orders</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-bag"></i>
                            </div>
                            <a href="{{ route('admin.orders.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box"
                            style="background: {{ $dahsboardStatus['shipped_orders']->first()->statusMaster->color ?? '#17a2b8' }}; color: #000;">
                            <div class="inner">
                                <h3>{{ $dahsboardStatus['shipped_orders']->count() }}</h3>
                                <p>Shipped Orders</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-bag"></i>
                            </div>
                            <a href="{{ route('admin.orders.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{$dahsboardStatus['user_count']}}</h3>
                                <p>User Registrations</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person-add"></i>
                            </div>
                            <a href="{{ route('admin.masters.customers.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3> {{ $dahsboardStatus['product_count'] }}
                                <small style="color: #f5d9d9; font-size: 12px;">
                                    Variants {{ $dahsboardStatus['product_variant'] }}
                                </small>
                                </h3>
    
                                <p>Products</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-pie-graph"></i>
                            </div>
                            <a href="{{ route('admin.masters.products.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-12 col-12">
                            <div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
                        {{-- @role('admin')
                        <a href="{{ route('admin.managers.index') }}">Manage Managers</a>
                        @endrole
                        
                        @hasanyrole('admin|manager')
                       
                        <a href="{{ route('admin.orders.index') }}">Orders</a>
                        @endhasanyrole --}}

                    </div>
                    <!-- ./col -->
                </div>
               
            </div><!-- /.container-fluid -->
        </section>
        @push('scripts')
            <script src="{{asset('adminassets/plugins/canvas.js/canvasjs.min.js') }}"></script>
            <script src="{{asset('adminassets/dist/js/pages/dashboard.js') }}"></script>
        @endpush
</x-admin.inner>