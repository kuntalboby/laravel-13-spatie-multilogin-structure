@props(['orderSummary', 'statusMasters'])
<div class="tab-pane fade show active" id="tab-summary" role="tabpanel">

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-hashtag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Order No.</span>
                    <span class="info-box-number">{{ $orderSummary->order_number }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Invoice No.</span>
                    <span class="info-box-number">{{ $orderSummary->invoice_number }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-calendar-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Order Date</span>
                    <span class="info-box-number" style="font-size: 1rem;">{{ \Carbon\Carbon::parse($orderSummary->order_date)->format('d M Y') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-wallet"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Amount</span>
                    <span class="info-box-number">₹ {{ $orderSummary->total_amount }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <table class="table table-sm table-bordered table-striped">
                <tbody>
                    <tr>
                        <th style="width: 40%">Order ID</th>
                        <td>#{{ $orderSummary->id }}</td>
                    </tr>
                    
                    <tr>
                        <th>Status</th>
                        <td><span class="badge p-2" style="background: {{ $orderSummary->statusMaster->color }}">
                        {{ $orderSummary->statusMaster->meaning }}
                        </span></td>
                    </tr>
                    <tr>
                        <th>Placed By</th>
                        <td>
                            @if ($orderSummary->invendotryUser->id === Auth::id())
                                <span class="badge badge-success">
                                  You
                                </span>
                                @else
                                 <span class="badge" style="background: #e011e7">
                                    {{  $orderSummary->invendotryUser->first_name . ' ' . $orderSummary->invendotryUser->last_name }}
                                 </span>

                                @endif
                        </td>
                    </tr>
                    {{-- <tr>
                        <th>Record</th>
                        <td><span class="badge badge-success">Active</span></td>
                    </tr> --}}
                </tbody>
            </table>
        </div>
    @if (!in_array($orderSummary->status_master_id, [4, 5, 6, 7]))
        <div class="col-md-6">
            <div class="callout callout-info">
                <h5>Update Order Status</h5>
                <div class="form-group mb-2">
                    <label for="order_update_comment" class="small font-weight-bold mb-1">Comment </label>
                    <textarea name="comment" id="order_update_comment" rows="3" class="form-control"></textarea>
                </div>
               
                    
                <div class="form-row">
                    <div class="form-group col-9 mb-2">
                        {{-- <label for="ship_email" class="small font-weight-bold mb-1">Email </label> --}}
                        <select 
                            class="form-control form-control-sm" 
                            id="master_status_id"
                            name="master_status_id"
                            data-current-status-id="{{ $orderSummary->status_master_id }}"
                            required >
                            @foreach ($statusMasters as $statusMaster)
                                <option value="{{ $statusMaster->id }}"
                                    @if ($statusMaster->id == $orderSummary->status_master_id)
                                    selected="selected"
                                    @endif
                                    >
                                        {{ $statusMaster->meaning }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-3 mb-2" id="actionBody">
                        <button type="button" class="btn btn-success" 
                        data-invoice="{{ $orderSummary->invoice_number }}"
                        id="updateOrderStatus">Update Status</button>                        
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    @push('scripts')
        <script>
            $(document).on('click', '#updateOrderStatus', function () {
                //  $('#actionBody').after('');
                const currentStatusId = $('#master_status_id').data('current-status-id');
                const getChangedStatus = $('#master_status_id').val();

                // console.log(currentStatusId , getChangedStatus); return false;
             if(confirm('Are you sure you want to update status ?')) {

                if(parseInt(currentStatusId) === parseInt(getChangedStatus)){
                     $('#actionBody').after(
                        `<div class="form-group col-12 mb-2">
                            <p class="badge badge-warning">This is the current status.</p>  
                         </div>`
                    );
                }else{

                $(this).prop('disabled',true);
                const getChangedStatus = $('#master_status_id').val();
                const statusComment = $('#order_update_comment').val();
                const invoice_number = $(this).data('invoice');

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
                    data: {
                        changed_master_status_id: getChangedStatus, comment: statusComment,
                        invoice_number: invoice_number
                    },
                    success: function (getData) {

                        // console.log(getData);
                        if (getData.status) {
                            window.location.reload();
                        } else {
                            $('#actionBody').after(
                                `<div class="form-group col-12  mb-2">
                                    <p class="badge badge-danger">${getData.msg}</p>  
                                 </div>`
                            );
                            $(this).prop('disabled', false);
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';
                        $(this).prop('disabled', false);
                        $.each(errors, function (field, messages) {
                            errorList += `<li>${messages}</li>`;
                        });
                        if (xhr.status === 422) {
                            $('#actionBody').after(
                                `<div class="form-group col-12 mb-2">
                                <p class="badge badge-danger">Something went wrong . ${errorList}</p>  
                                </div>`
                            );
                        } else {

                            $('#actionBody').after(
                                `<div class="form-group col-12 mb-2">
                                  <p class="badge badge-danger">Something went wrong . ${errorList}</p>  
                                </div>`
                            );
                        }


                    }



                });

                }
            }else{
                return false;
            }
                });


        </script>

    @endpush
</div>