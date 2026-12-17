<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\MasterStockTracker;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\StatusMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportsController extends Controller
{
    //
    protected $orderRange = [
            '1' => 'Today',
            '2' => 'Yesterday',
            '3' => 'Last Week',
            '4' => 'Last Month',
            '5' => 'This Year',
            '6' => 'Custom Date Range',
        ];

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Order::class);
        // Logic for generating reports and statistics
        $statuses = StatusMaster::select('id', 'meaning')->get();
        $orderRange = $this->orderRange;
        return view('admin.reports.index', compact('statuses','orderRange'));
    }
    public function generateOrderReport(Request $request)
    {
       Gate::authorize('viewAny', Order::class);
       $query = Order::query();

        // Apply filters based on the request parameters
        if ($request->filled('status')) {
            $query->where('master_status_id', $request->input('status'));
        }

        $orderRange = $request->input('range');
        if ($request->filled('range')) {
            switch ($orderRange) {
                case '1': // Today
                    $query->whereDate('order_date', now()->toDateString());
                    break;
                case '2': // Yesterday
                    $query->whereDate('order_date', now()->subDay()->toDateString());
                    break;
                case '3': // Last Week
                    $query->whereBetween('order_date', [now()->subWeek(), now()]);
                    break;
                case '4': // Last Month
                    $query->whereBetween('order_date', [now()->subMonth(), now()]);
                    break;
                case '5': // This Year
                    $query->whereYear('order_date', now()->year);
                    break;
                case '6': // Custom Date Range
                    if ($request->filled('start_date') && $request->filled('end_date')) {
                        $query->whereBetween('order_date', [$request->input('start_date'), $request->input('end_date')]);
                    }
                    break;
            }
        }
        $orders = $query->with([
        'orderDetails',
        'customer:id,first_name,last_name',
        'customerOrderAddress:id,email,phone_number,addressline_1,city,state,pin',
        'statusMaster:id,meaning,color',
      ])->orderByDesc('order_date')->lazy(500);

            $spreadsheet = new Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();
                $dateRn='All Orders';
                $dateRn = $orderRange && $orderRange < 6 ? $this->orderRange[$orderRange] : $request->input('start_date') . ' to ' . $request->input('end_date'); 
                $sheet->setTitle('Order Report -'.$dateRn);

                // 1. Set Header Row
                $headers = [
                    'Order Number',
                    'Invoice Number',
                    'Order Date',
                    'Status',
                    'Customer',
                    'Product Name',
                    'Brand',
                    'Size',
                    'Color',
                    'Quantity',
                    'MRP',
                    'Item Discount (%)',
                    'Selling Price',
                    'GST (%)',
                    'Item Total',
                    'Delivery Charges',
                    'Order Total Amount',
                    'Comment',
                ];
            foreach ($headers as $index => $heading) {
                $colLetter = Coordinate::stringFromColumnIndex($index + 1);
                $sheet->setCellValue("{$colLetter}1", $heading);
            }
            $lastCol = Coordinate::stringFromColumnIndex(count($headers));
            $sheet->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);
             $row = 2;
            foreach ($orders as $order) {
                    $customerName = trim(($order->customer?->first_name ?? '') . ' ' . ($order->customer?->last_name ?? ''));
                    $orderDate = $order->order_date ? Carbon::parse($order->order_date)->format('Y-m-d H:i') : '';
                    $customerInfo = $order->customerOrderAddress;

                    // Build address cleanly once per order (avoids null crash & stray commas)
                    $addressParts = $customerInfo ? array_filter([
                        $customerName,
                        $customerInfo->phone_number,
                        $customerInfo->alt_phone_number,
                        $customerInfo->addressline_1,
                        $customerInfo->city,
                        trim(($customerInfo->state ?? '') . ($customerInfo->pin ? ' - ' . $customerInfo->pin : '')),
                        $customerInfo->landmark ? 'Landmark: ' . $customerInfo->landmark : null,
                        $customerInfo->instruction ? 'Note: ' . $customerInfo->instruction : null,
                    ]) : array_filter([$customerName]);

                    $customerCompleteAddress = implode(', ', $addressParts);

                    // Prepare status hex color once per order
                    $statusHex = null;
                    if (!empty($order->statusMaster?->color)) {
                        $hex = ltrim($order->statusMaster->color, '#');
                        if (strlen($hex) === 6) {
                            $statusHex = $hex;
                        }
                    }

                    $items = $order->orderDetails->isNotEmpty() ? $order->orderDetails : [null];

                    foreach ($items as $item) {
                        $sheet->fromArray([
                            (string) ($order->order_number ?? ''),
                            (string) ($order->invoice_number ?? ''),
                            $orderDate,
                            $order->statusMaster?->meaning ?? 'N/A',
                            $customerCompleteAddress,
                            (string) ($item?->product_name ?? ''),
                            $item?->brand_name ?? '',
                            $item?->brand_size_name ?? '',
                            $item?->color_name ?? '',
                            $item?->quantity ?? 0,
                            $item?->mrp ?? 0,
                            $item?->discount_percentage ?? 0,
                            $item?->selling_price ?? 0,
                            $item?->gst ?? 0,
                            $item?->total ?? 0,
                            $order->delivery_charges ?? 0,
                            $order->total_amount ?? 0,
                            $order->comment ?? '',
                        ], null, "A{$row}");

                        // Force string type for Order Number, Invoice Number & Product Name
                        $sheet->setCellValueExplicit("A{$row}", (string) ($order->order_number ?? ''), DataType::TYPE_STRING);
                        $sheet->setCellValueExplicit("B{$row}", (string) ($order->invoice_number ?? ''), DataType::TYPE_STRING);
                        $sheet->setCellValueExplicit("F{$row}", (string) ($item?->product_name ?? ''), DataType::TYPE_STRING);

                        if ($statusHex) {
                            $sheet->getStyle("D{$row}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setRGB($statusHex);
                        }

                        $row++;
                    }
                }
            // 3. Auto-size all columns
            for ($i = 1; $i <= count($headers); $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }

            // 4. Stream download
            $fileName = 'order-report-' . now()->format('Y-m-d') . '.xlsx';

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]);
            

        // return view('admin.reports.order-report', compact('orders'));
    }  
    
    
    public function generateStockReport(Request $request)
    {   
        // return $request;
       Gate::authorize('viewAny', Order::class);
        try {

            $request->validate([
                'range' => 'required|in:0,1,2,3,4,5,6',
                'start_date' => 'required_if:range,6|date',
                'end_date' => 'required_if:range,6|date|after_or_equal:start_date',
          ]);
            Artisan::call('stock:process-master');
        //   fetch data

        $query = MasterStockTracker::query();

        // Apply filters based on the request parameters
        if ($request->filled('product_id') && $request->input('product_id') != '0') {
            $query->where('product_id', $request->input('product_id'));
        }
        if ($request->filled('product_price_id') && $request->input('product_price_id') != '0') {
            $query->where('id', $request->input('product_price_id'));
        }
                
        $dateRange = $request->input('range');
        if ($request->filled('range')) {
            switch ($dateRange) {
                case '1': // Today
                    $query->whereDate('record_date', now()->toDateString());
                    break;
                case '2': // Yesterday
                    $query->whereDate('record_date', now()->subDay()->toDateString());
                    break;
                case '3': // Last Week
                    $query->whereBetween('record_date', [now()->subWeek(), now()]);
                    break;
                case '4': // Last Month
                    $query->whereBetween('record_date', [now()->subMonth(), now()]);
                    break;
                case '5': // This Year
                    $query->whereYear('record_date', now()->year);
                    break;
                case '6': // Custom Date Range
                    if ($request->filled('start_date') && $request->filled('end_date')) {
                        $query->whereBetween('record_date', [$request->input('start_date'), $request->input('end_date')]);
                    }
                    break;
            }
        }

        $masterRecords = $query->with([
            'product:id,name',
            'productPrice'
        ])->orderByDesc('record_date')->lazy(500);


        // return $masterRecords;


                    $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 3. Safely set Sheet Title (Max 31 chars, no invalid characters)
        $orderRange = $request->input('order_range');
        $dateRn = 'All Records';
        if ($orderRange) {
            $dateRn = $orderRange < 6 
                ? ($this->orderRange[$orderRange] ?? 'Filtered') 
                : $request->input('start_date') . ' to ' . $request->input('end_date');
        }
        $cleanTitle = preg_replace('/[\\\\\/\?\*\[\]:]/', '-', 'Stock Report - ' . $dateRn);
        $sheet->setTitle(Str::limit($cleanTitle, 31, ''));

        // 4. Define and style Headers
        $headers = [
            'Record Date',
            'Product Name',
            'Product Variant',
            'Opening Stock',
            'Added Stock',
            'Sold Stock',
            'Damaged Stock',
            'Closing Stock',
            'Selling Price'
        ];

        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2F5597']
            ]
        ]);

        // 5. Write rows in batches of 500 to keep memory low
        $rowIndex = 2;
        $batch = [];

        foreach ($masterRecords as $record) {
            // Adjust variant & price column names to match your productPrice table
            $variant = $record->productPrice 
                ? trim(($record->productPrice->sku ?? '')) 
                : 'N/A';

            $batch[] = [
                $record->record_date,
                $record->product?->name ?? 'N/A',
                $variant ?: 'Default',
                $record->opening_stock_quantity ?? 0,
                $record->add_stock_quantity ?? 0,
                $record->sold_stock_quantity ?? 0,
                $record->damaged_stock_quantity ?? 0,
                $record->closing_stock_quantity ?? 0,
                $record->productPrice?->selling_price ?? 0,
            ];

            if (count($batch) === 500) {
                $sheet->fromArray($batch, null, "A{$rowIndex}");
                $rowIndex += count($batch);
                $batch = [];
            }
        }

        // Write any remaining rows
        if (!empty($batch)) {
            $sheet->fromArray($batch, null, "A{$rowIndex}");
        }

        // 6. Set fixed column widths (much faster than autoSize for large exports)
        $widths = [
            'A' => 15, // Record Date
            'B' => 30, // Product Name
            'C' => 22, // Product Variant
            'D' => 15, // Opening Stock
            'E' => 15, // Added Stock
            'F' => 15, // Sold Stock
            'G' => 16, // Damaged Stock
            'H' => 15, // Closing Stock
            'I' => 15, // Selling Price
        ];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // 7. Stream the download
        $fileName = 'Stock_Report_' . now()->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    
        //end




        } catch (ValidationException $e) {
            //throw $th;
            $errors = $e->errors();
            return response()->json([
                'status' => false,
                'type' => 'VALIDATION',
                'errors' => $errors,
            ], 422);
        }
    }

    public function stocks(Request $request)
    {
        Gate::authorize('viewAny', Order::class);
        $products = Product::with(['category:id,name', 'brand:id,name'])->orderBy('name')->get();
        $durations = $this->orderRange; // Reuse the same order range for stock reports
        return view('admin.reports.stocks', compact('durations','products'));
    }

    public function productVariants(Request $request)
    {
        Gate::authorize('viewAny', Order::class);
        // return $request;
        $request->validate([
            'search.product_id' => 'required|exists:products,id',
        ]);
        $productId = $request->input('search.product_id');
        if (!$productId) {
            return response()->json(['status' => false, 'message' => 'Product ID is required.'], 400);
        }

        $variants = ProductPrice::where('product_id', $productId)
            ->select('id', 'sku','product_id', 'brand_size_id', 'color_id')
            ->with(['product:id,gender_id,brand_id,name','product.brand:id,name','product.gender:id,name', 'brandSize:id,size', 'color:id,name'])
            ->get();

        return response()->json(['status' => true, 'variants' => $variants]);
    }

}
