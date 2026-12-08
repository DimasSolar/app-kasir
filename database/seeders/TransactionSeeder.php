<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Generates ~90 days of sales history for demos, dashboard and reports.
 * Skips if transactions already exist, so re-running the seeder never duplicates data.
 * Deterministic (fixed seed) so everyone sees the same data.
 */
class TransactionSeeder extends Seeder
{
    private const DAYS = 90;

    public function run(): void
    {
        if (Transaction::query()->exists()) {
            $this->command?->warn('Transactions already exist, skipping TransactionSeeder.');

            return;
        }

        $cashiers = User::whereIn('role', ['cashier', 'admin'])->orderBy('id')->get();
        $products = Product::orderBy('id')->get()->keyBy('id');

        if ($cashiers->isEmpty() || $products->isEmpty()) {
            return;
        }

        // stock sold in the history is subtracted; top it up first so we never go negative
        $stock = $products->map(fn ($p) => $p->stock + 150)->all();
        $productIds = $products->keys()->all();
        $seq = 0;

        mt_srand(20261208);

        DB::transaction(function () use ($cashiers, $products, &$stock, $productIds, &$seq) {
            for ($d = self::DAYS; $d >= 1; $d--) {
                $day = now()->subDays($d)->startOfDay();

                // weekends are busier; a gentle upward trend over the period
                $base = $day->isWeekend() ? 9 : 6;
                $count = $base + (int) ((self::DAYS - $d) / 30) + mt_rand(0, 4);

                $times = [];
                for ($i = 0; $i < $count; $i++) {
                    $times[] = $day->copy()->setTime(mt_rand(8, 20), mt_rand(0, 59), mt_rand(0, 59));
                }
                sort($times);

                foreach ($times as $at) {
                    $this->makeTransaction($at, $cashiers[mt_rand(0, $cashiers->count() - 1)], $products, $stock, $productIds, ++$seq);
                }
            }

            foreach ($stock as $id => $qty) {
                Product::whereKey($id)->update(['stock' => $qty]);
            }
        });

        $this->command?->info("Seeded {$seq} transactions over " . self::DAYS . ' days.');
    }

    private function makeTransaction($at, User $cashier, $products, array &$stock, array $productIds, int $seq): void
    {
        $lines = [];
        $total = 0;

        foreach ((array) array_rand(array_flip($productIds), mt_rand(1, 5)) as $id) {
            $id = (int) $id;
            $qty = mt_rand(1, 100) <= 80 ? mt_rand(1, 3) : mt_rand(4, 6);
            if ($stock[$id] < $qty) {
                continue;
            }

            $price = $products[$id]->price;
            $lines[] = ['product_id' => $id, 'price' => $price, 'qty' => $qty, 'subtotal' => $price * $qty,
                'created_at' => $at, 'updated_at' => $at];
            $total += $price * $qty;
            $stock[$id] -= $qty;
        }

        if (! $lines) {
            return;
        }

        // customers usually round up to a convenient banknote
        $paid = $total;
        if (mt_rand(1, 100) > 25) {
            $paid = (int) (ceil($total / 10000) * 10000);
            if ($paid === $total && mt_rand(0, 1)) {
                $paid += 10000;
            }
        }

        $transaction = new Transaction([
            'user_id' => $cashier->id,
            'invoice_no' => 'INV-' . $at->format('YmdHis') . '-' . str_pad((string) ($seq % 900 + 100), 3, '0'),
            'total' => $total,
            'paid' => $paid,
            'change' => $paid - $total,
        ]);
        $transaction->created_at = $at;
        $transaction->updated_at = $at;
        $transaction->save();

        $transaction->items()->insert(array_map(fn ($l) => $l + ['transaction_id' => $transaction->id], $lines));
    }
}
