<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::withCount('items')->with('user')
            ->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();

        $categories = Category::whereHas('products', fn ($q) => $q->where('stock', '>', 0))
            ->orderBy('name')->get();

        return view('transactions.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'paid' => ['required', 'integer', 'min:0'],
        ]);

        $transaction = DB::transaction(function () use ($data) {
            $total = 0;
            $rows = [];

            // merge duplicate products, lock rows to avoid overselling
            $qtyByProduct = collect($data['items'])->groupBy('product_id')->map(fn ($g) => $g->sum('qty'));

            foreach ($qtyByProduct as $productId => $qty) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->name} (available {$product->stock}).",
                    ]);
                }

                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'price' => $product->price,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
                $product->decrement('stock', $qty);
            }

            if ($data['paid'] < $total) {
                throw ValidationException::withMessages(['paid' => 'Payment is less than the total.']);
            }

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'invoice_no' => 'INV-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'total' => $total,
                'paid' => $data['paid'],
                'change' => $data['paid'] - $total,
            ]);

            $transaction->items()->createMany($rows);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaction saved.');
    }

    public function show(Transaction $transaction)
    {
        abort_unless(auth()->user()->isAdmin() || $transaction->user_id === auth()->id(), 403);

        $transaction->load('items.product', 'user');

        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Request $request, Transaction $transaction)
    {
        abort_unless(auth()->user()->isAdmin() || $transaction->user_id === auth()->id(), 403);

        $transaction->load('items.product', 'user');

        return view('transactions.receipt', [
            'transaction' => $transaction,
            'store' => config('store'),
            'autoprint' => $request->boolean('autoprint'),
        ]);
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->qty); // restore stock
            }
            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted and stock restored.');
    }
}
