@section('title', 'Size :' . $size->name)
<x-admin.inner>
    @php
$params['title'] = 'Size' . $size->name;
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
                            <h3 class="card-title">Create Size</h3>
                            <div class="card-tools">

                                <a href="{{route('admin.masters.size')}}" class="btn btn-light">
                                    Back
                                </a>

                            </div>
                        </div>

                        <form action="{{route('admin.masters.size.update', ['slug' => $size->randomid])}}"
                            enctype="multipart/form-data" method="post">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">Name *</label>
                                            <input type="text" id="name" class="form-control" name="name"
                                                value="{{ old('name', $size->name) }}" placeholder="size"
                                                required>
                                        </div>
                                    </div>
                                    @php
                                        $target_age = [
                                            'A' => 'Adult',
                                            'K' => 'Kids',
                                        ];
                                        $size_for = [
                                            'T' => 'Topwear',
                                            'B' => 'Bottom',
                                            'S' => 'Shoes',
                                            'F' => 'Free Size',
                                        ];
                                     @endphp
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="target_age">For *</label>
                                            <select class="form-control" name="target_age" id="target_age" required>
                                                <option value="0">Choose Target Age</option>
                                                @foreach ($target_age as $kt => $target)
                                                    <option 
                                                    @if ($size->target_age == $kt)
                                                        selected="selected" 
                                                    @endif
                                                    value="{{ $kt }}">{{$target}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="size_for">Size For *</label>
                                            <select class="form-control" name="size_for" id="size_for" required>
                                                <option value="0">Choose One</option>
                                                 @foreach ($size_for as $kz => $sizefr)
                                                    <option 
                                                     @if ($size->size_for == $kz)
                                                        selected="selected" 
                                                    @endif
                                                    value="{{ $kz }}"> {{$sizefr}}</option>
                                                 @endforeach                                    
                                            </select>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-3">
                                        <div class="form-group text-center">
                                            <label for="status">Status</label>
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" name="status" value="1"
                                                    type="checkbox" id="status" 
                                                    @if ($size->status == '0')
                                                    checked="checked" @endif {{ old('status') ? 'checked' : '' }} />
                                                <label for="status" class="custom-control-label">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>

                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->


                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

</x-admin.inner>