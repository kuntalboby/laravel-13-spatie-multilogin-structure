<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice #{{ $order->invoice_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            color: #333;
        }

        .header {
            width: 100%;
            margin-bottom: 30px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f4f4f4;
        }

        .totals {
            float: right;
            margin-top: 20px;
            width: 250px;
        }
    </style>
</head>

<body>
    <table class="header">
        <tr>
            <td>
                <h2>Your Company Name</h2>
                <p>123 Business Street<br>City, State, ZIP</p>
            </td>
            <td style="text-align: right;">
                <h1>INVOICE</h1>
                <p>
                        <strong>Invoice #:</strong> {{ $order->order_number }}<br>
                        <strong>Date:</strong> {{ $order->order_date->format('d-m-Y') }}
                </p>
                <p><strong>Current Status:</strong> <span style="padding:5px;border-radius:5px;color:{{ $order->statusMaster->color }}">{{ $order->statusMaster->meaning }}</span></p>
            </td>
        </tr>
    </table>
    {{-- customer Address --}}
    <table class="header">
        <tr>
            <td style="text-align: left;">
                <h2>Address Details</h2>
                <p>
                    <strong>Name:</strong> {{ $order->customer->first_name }} {{ $order->customer->last_name }}<br>
                    <strong>Email:</strong> {{ $order->customerOrderAddress->email }}<br>
                    <strong>Phone:</strong> {{ $order->customerOrderAddress->phone_number }}<br>
                    <strong>Alternate Phone:</strong> {{ $order->customerOrderAddress->alternate_phone_number }}<br>
                    <strong>Address:</strong> {{ $order->customerOrderAddress->addressline_1.', '.$order->customerOrderAddress->city.', '.$order->customerOrderAddress->district.', '.$order->customerOrderAddress->state.', '.$order->customerOrderAddress->pin }}<br>
                    <strong>Landmark:</strong> {{ $order->customerOrderAddress->landmark }}<br>
                    <strong>Instruction:</strong> {{ $order->customerOrderAddress->instruction }}<br>
                    
                </p>
            </td>
        </tr>
    </table>
    {{-- end --}}
    <table class="table" style="border-top: 2px solid {{ $order->statusMaster->color }}">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderDetails as $item)
                <tr>
                    <td>{{ $item->product_name }}-{{ $item->product_sku }}</td>
                    <td>{{ (int) $item->quantity }}</td>
                    <td style="font-family: 'DejaVu Sans', sans-serif;">₹{{ number_format($item->selling_price, 2) }}</td>
                    <td style="font-family: 'DejaVu Sans', sans-serif;">₹{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p style="font-family: 'DejaVu Sans', sans-serif;"><strong>Shipping Charges:</strong> ₹{{ number_format($order->delivery_charges, 2) }}</p>
        <p style="font-family: 'DejaVu Sans', sans-serif;"><strong>GST:</strong> ₹{{ number_format($order->gst, 2) }}</p>
        <p style="font-family: 'DejaVu Sans', sans-serif;"><strong>Discount Percentage:</strong> {{ number_format($order->discount_percentage, 2) }}%</p>
        <p style="font-family: 'DejaVu Sans', sans-serif;"><strong>Grand Total:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
    </div>
</body>

</html>