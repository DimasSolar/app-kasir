<?php

namespace App\Support;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Sales aggregations shared by the dashboard, the reports page and the CSV export,
 * so all three always show the same numbers. $from / $to are inclusive.
 */
class SalesReport
{
    public static function summary(Carbon $from, Carbon $to): array
    {
        $transactions = Transaction::whereBetween('created_at', [$from, $to]);

        $count = (clone $transactions)->count();
        $revenue = (int) (clone $transactions)->sum('total');
        $itemsSold = (int) self::itemsQuery($from, $to)->sum('transaction_items.qty');

        return [
            'revenue' => $revenue,
            'transactions' => $count,
            'items_sold' => $itemsSold,
            'average' => $count > 0 ? intdiv($revenue, $count) : 0,
        ];
    }

    /** One row per day that has sales: date, count, revenue. */
    public static function daily(Carbon $from, Carbon $to): Collection
    {
        return Transaction::whereBetween('created_at', [$from, $to])
            ->get(['total', 'created_at'])
            ->groupBy(fn ($t) => $t->created_at->format('Y-m-d'))
            ->map(fn ($group, $date) => (object) [
                'date' => $date,
                'count' => $group->count(),
                'revenue' => (int) $group->sum('total'),
            ])
            ->sortKeys()
            ->values();
    }

    /** Best sellers by revenue. Rows: code, name, category, qty, revenue. */
    public static function products(Carbon $from, Carbon $to, ?int $limit = null): Collection
    {
        $query = self::itemsQuery($from, $to)
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->groupBy('products.id', 'products.code', 'products.name', 'categories.name')
            ->selectRaw('products.code, products.name, categories.name as category, SUM(transaction_items.qty) as qty, SUM(transaction_items.subtotal) as revenue')
            ->orderByDesc('revenue')
            ->orderBy('products.name');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get()->each(fn ($row) => $row->category = $row->category ?? 'Uncategorized');
    }

    /** Rows: category, qty, revenue. Uses each product's *current* category. */
    public static function categories(Carbon $from, Carbon $to): Collection
    {
        return self::itemsQuery($from, $to)
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->groupBy('categories.id', 'categories.name')
            ->selectRaw('categories.name as category, SUM(transaction_items.qty) as qty, SUM(transaction_items.subtotal) as revenue')
            ->orderByDesc('revenue')
            ->get()
            ->each(fn ($row) => $row->category = $row->category ?? 'Uncategorized');
    }

    /** Rows: name, trx, revenue. */
    public static function cashiers(Carbon $from, Carbon $to): Collection
    {
        return Transaction::query()
            ->leftJoin('users', 'users.id', '=', 'transactions.user_id')
            ->whereBetween('transactions.created_at', [$from, $to])
            ->groupBy('users.id', 'users.name')
            ->selectRaw('users.name as name, COUNT(*) as trx, SUM(transactions.total) as revenue')
            ->orderByDesc('revenue')
            ->get()
            ->each(fn ($row) => $row->name = $row->name ?? '—');
    }

    private static function itemsQuery(Carbon $from, Carbon $to): Builder
    {
        return TransactionItem::query()
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_items.product_id')
            ->whereBetween('transactions.created_at', [$from, $to]);
    }
}
