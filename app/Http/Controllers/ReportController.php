<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Support\SalesReport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'summary' => SalesReport::summary($from, $to),
            'daily' => SalesReport::daily($from, $to),
            'products' => SalesReport::products($from, $to),
            'categories' => SalesReport::categories($from, $to),
            'cashiers' => SalesReport::cashiers($from, $to),
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->range($request);
        $type = $request->query('type') === 'products' ? 'products' : 'transactions';
        $filename = "sales-{$type}-{$from->format('Ymd')}-{$to->format('Ymd')}.csv";

        return response()->streamDownload(function () use ($type, $from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads accents correctly

            $write = fn (array $row) => fputcsv($out, array_map([self::class, 'safe'], $row), ',', '"', '');

            if ($type === 'products') {
                $write(['Code', 'Product', 'Category', 'Qty sold', 'Revenue']);
                foreach (SalesReport::products($from, $to) as $r) {
                    $write([$r->code, $r->name, $r->category, (int) $r->qty, (int) $r->revenue]);
                }
            } else {
                $write(['Invoice', 'Date', 'Cashier', 'Total', 'Paid', 'Change']);
                $rows = Transaction::with('user')->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();
                foreach ($rows as $t) {
                    $write([$t->invoice_no, $t->created_at->format('Y-m-d H:i:s'), $t->user->name ?? '', $t->total, $t->paid, $t->change]);
                }
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: Carbon, 1: Carbon} inclusive range; defaults to the current month so far */
    private function range(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->input('to'))->endOfDay() : now()->endOfDay();

        if ($from->gt($to)) { // only "to" given, and it is before the default start
            $from = $to->copy()->startOfDay();
        }

        return [$from, $to];
    }

    /** Neutralise spreadsheet formulas in user-entered text (CSV injection). */
    public static function safe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
