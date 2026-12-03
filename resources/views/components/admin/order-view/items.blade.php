@props(['orderItems'])
<div class="tab-pane fade" id="tab-items" role="tabpanel">
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-nowrap">
            <thead class="thead-light">
                <tr>
                    <th style="width: 40px">#</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Gender</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Buying</th>
                    <th class="text-right">MRP</th>
                    <th class="text-right">Disc %</th>
                    <th class="text-right">GST</th>
                    <th class="text-right">Selling</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                        $totalItems = 0;
                        $totalPrice = 0;
                @endphp
                @forelse ($orderItems->orderDetails as $key => $items)
                    @php
                        $totalItems += $items->quantity;
                        $totalPrice += (float)$items->total;
                    @endphp
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><code>{{$items->product_sku}}</code></td>
                            <td><strong>{{$items->product_name}}</strong></td>
                            <td>{{$items->category_name}}</td>
                            <td>{{$items->brand_name}}</td>
                            <td><span class="badge badge-secondary">{{$items->brand_size_name}}</span></td>
                            <td>{{$items->color_name}}</td>
                            <td>{{$items->gender}}</td>
                            <td class="text-right">{{(int) $items->quantity}}</td>
                            <td class="text-right">{{$items->buying_price}}</td>
                            <td class="text-right text-muted"><del>{{$items->mrp}}</del></td>
                            <td class="text-right">{{$items->discount_percentage}}%</td>
                            <td class="text-right">{{$items->gst}}</td>
                            <td class="text-right">{{$items->selling_price}}</td>
                            <td class="text-right"><strong>{{$items->total}}</strong></td>
                        </tr>
                @empty
                        <tr>
                            <td colspan="15">No items available</td>
                        </tr>
                @endforelse
               
                
            </tbody>
            <tfoot>
                <tr class="bg-light">
                    <th colspan="8" class="text-right">Totals</th>
                    <th class="text-right">{{ $totalItems }}</th>
                    <th colspan="5"></th>
                    <th class="text-right">₹{{ $totalPrice}}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>