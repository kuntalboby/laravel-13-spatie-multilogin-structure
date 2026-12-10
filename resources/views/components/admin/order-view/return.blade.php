@props(['orderItems'])
<div class="tab-pane fade" id="tab-return" role="tabpanel">
    <div class="table-responsive">
    <form
        id="order_return_form"
        method="post"
        action="{{ route('admin.order.order-return') }}"
        >
        @csrf
        @method('PUT')
        <input type="hidden" name="action_type" id="action_type" value="" />
        <input type="hidden" name="order_invoice_number" id="order_invoice_number" value="{{ $orderItems->invoice_number }}" />
        <input type="hidden" name="order_slug" id="order_slug" value="{{ $orderItems->randomid }}" />
        <table class="table table-bordered table-hover text-nowrap">
            <thead class="thead-light">
                <tr>
                    <th style="width: 40px">#</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th class="text-right">Qty</th>
                     @if (!in_array($orderItems->status_master_id, [4, 5, 6]))
                     <th class="text-right">Returned</th>
                     @endif
                </tr>
            </thead>
            <tbody>

                @forelse ($orderItems->orderDetails as $key => $items)

                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><code>{{$items->product_sku}}</code></td>
                        <td><strong>{{$items->product_name}}</strong></td>
                        <td>{{$items->brand_name}}</td>
                        <td><span class="badge badge-secondary">{{$items->brand_size_name}}</span></td>
                        <td>{{$items->color_name}}</td>
                        <td class="text-right">{{(int) $items->quantity}}</td>
                         @if (!in_array($orderItems->status_master_id, [4, 5, 6 , 7]))
                         <td class="text-right">
                            <input type="number"
                                    name="new_quantity[{{ $items->id }}]"
                                    max="{{(int) $items->quantity}}"
                                    min="0"
                                    placeholder="Max return {{  $items->quantity }}"
                                    id="new_quantity_{{ $items->quantity }}"
                                    class="form-control"
                                    value="0"

                            />
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="15">No items available</td>
                    </tr>
                @endforelse
            </tbody>
           @if (!in_array($orderItems->status_master_id, [4, 5, 6 , 7]))     
            <tfoot>
                <tr class="bg-light">
                    <th colspan="8" class="text-right">
                        <textarea name="status_comment" id="status_comment" 
                        placeholder="Make comment if any"
                        class="form-control" rows="5"></textarea>
                    </th>
                </tr>
                <tr class="bg-light">
                    <th colspan="8" class="text-right">
                        <button type="button" 
                        data-type="C"
                        class="btn btn-danger actionForOrder" 
                        id="cancelEntireOrder">Complete Return / Cancel</button>
                        <button type="button"
                            class="btn btn-success actionForOrder"
                            data-type="PR"
                            id="updateOrderBtn"
                        >Partial Return</button>
                    </th>
                    
                </tr>
            </tfoot>
            @endif
        </table>
        </form>
    </div>
    @push('scripts')
        <script src="{{asset('adminassets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
        <script src="{{asset('adminassets/plugins/jquery-validation/additional-methods.min.js') }}"></script>
        <script>

            $('.actionForOrder').on('click',function(){
                const typeOfAction = $(this).attr('data-type');
                let alertMsg = '';
                $('#action_type').val(typeOfAction);
                if(typeOfAction === 'PR'){
                    alertMsg = 'Are you sure you want to return products ?';
                }else{
                    alertMsg = 'Are you sure you want to cancel the order?';
                }
                if (confirm(alertMsg)) {
                    $('#order_return_form').submit();
                }
            });

           $("#order_return_form").validate({
            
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

            // Loop through all dynamic quantity inputs and add rules
            $('input[name^="new_quantity["]').each(function () {
                $(this).rules("add", {
                    required: true,
                    digits: true,
                    min: 0,
                });
            });
        </script>

    @endpush
</div>