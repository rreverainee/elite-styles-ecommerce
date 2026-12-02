<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SalesReportController extends Controller
{
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d',
            'group_by' => 'nullable|in:daily,monthly',
        ]);

        $startDate = Carbon::parse(
            $validated['start_date'] ?? now()->subDays(29)->toDateString()
        )->startOfDay();

        $endDate = Carbon::parse(
            $validated['end_date'] ?? now()->toDateString()
        )->endOfDay();

        if ($startDate->gt($endDate)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'end_date' => 'The end date must be on or after the start date.',
            ]);
        }

        if ($startDate->diffInDays($endDate) > 366) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'end_date' => 'Please select a date range of up to one year.',
            ]);
        }

        return [
            $startDate,
            $endDate,
            $validated['group_by'] ?? 'daily',
        ];
    }

    private function salesQuery($startDate, $endDate)
    {
        return Order::query()
            ->where('status', 'delivered')
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [
                $startDate,
                $endDate,
            ]);
    }

    public function index(Request $request)
    {
        [$startDate, $endDate, $groupBy] = $this->filters($request);

        $salesQuery = $this->salesQuery($startDate, $endDate);

        $totalRevenue = (clone $salesQuery)
            ->sum('total_amount');

        $totalSales = (clone $salesQuery)
            ->count();

        $averageOrderValue = $totalSales > 0
            ? $totalRevenue / $totalSales
            : 0;

        $soldItemsQuery = OrderItem::whereHas(
            'order',
            function ($query) use ($startDate, $endDate) {
                $query->where('status', 'delivered')
                    ->where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        $startDate,
                        $endDate,
                    ]);
            }
        );

        $unitsSold = (clone $soldItemsQuery)
            ->sum('quantity');

        $bestSellingProducts = (clone $soldItemsQuery)
            ->select('product_name')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('SUM(subtotal) as product_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_quantity')
            ->orderBy('product_name')
            ->limit(5)
            ->get();

        $dateFormat = $groupBy === 'monthly'
            ? '%Y-%m'
            : '%Y-%m-%d';

        $salesData = (clone $salesQuery)
            ->selectRaw(
                'DATE_FORMAT(created_at, ?) as period',
                [$dateFormat]
            )
            ->selectRaw('SUM(total_amount) as revenue')
            ->selectRaw('COUNT(*) as transactions')
            ->groupBy('period')
            ->orderBy('period')
            ->get()
            ->keyBy('period');

        $chartData = [];

        $cursor = $groupBy === 'monthly'
            ? $startDate->copy()->startOfMonth()
            : $startDate->copy()->startOfDay();

        while ($cursor->lte($endDate)) {

            $key = $groupBy === 'monthly'
                ? $cursor->format('Y-m')
                : $cursor->format('Y-m-d');

            $record = $salesData->get($key);

            $chartData[] = [
                'label' => $groupBy === 'monthly'
                    ? $cursor->format('M Y')
                    : $cursor->format('M d, Y'),

                'revenue' => (float) ($record->revenue ?? 0),

                'transactions' => (int) ($record->transactions ?? 0),
            ];

            if ($groupBy === 'monthly') {
                $cursor->addMonth();
            } else {
                $cursor->addDay();
            }
        }

        $maxRevenue = max(
            1,
            collect($chartData)->max('revenue') ?? 0
        );

        $transactions = (clone $salesQuery)
            ->withCount('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.sales.index', compact(
            'startDate',
            'endDate',
            'groupBy',
            'totalRevenue',
            'totalSales',
            'averageOrderValue',
            'unitsSold',
            'bestSellingProducts',
            'chartData',
            'maxRevenue',
            'transactions'
        ));
    }

    public function export(Request $request)
    {
        [$startDate, $endDate, $groupBy] = $this->filters($request);

        $filename = 'elite-styles-sales-'
            . $startDate->format('Y-m-d')
            . '-to-'
            . $endDate->format('Y-m-d')
            . '.csv';

        return response()->streamDownload(function () use (
            $startDate,
            $endDate
        ) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Order Number',
                'Customer Name',
                'Order Date',
                'Subtotal',
                'Shipping Fee',
                'Total Amount',
                'Payment Method',
                'Payment Status',
                'Order Status',
            ], ',', '"', '');

            $this->salesQuery($startDate, $endDate)
                ->orderBy('id')
                ->chunkById(500, function ($orders) use ($file) {

                    foreach ($orders as $order) {

                        fputcsv($file, [
                            $this->safeCsv($order->order_number),
                            $this->safeCsv($order->customer_name),
                            $order->created_at->format('Y-m-d H:i:s'),
                            $order->subtotal,
                            $order->shipping_fee,
                            $order->total_amount,
                            'Cash on Delivery',
                            ucfirst($order->payment_status),
                            ucfirst($order->status),
                        ], ',', '"', '');
                    }
                });

            fclose($file);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function safeCsv($value): string
    {
        $value = (string) $value;

        if (preg_match('/^[\s]*[=+\-@]|^[\t\r\n]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}