@extends('layouts.kasir')
@section('content')
<div class="card"><div class="card-body">
    <h4>{{ $transaction->invoice_no }}</h4>
    <p class="text-muted">{{ $transaction->created_at->format('d M Y H:i') }} &middot; Cashier: {{ $transaction->user->name ?? '-' }}</p>
    <table class="table">
        <thead><tr><th>Product</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
        @foreach ($transaction->items as $i)
            <tr>
                <td>{{ $i->product->name }}</td>
                <td class="text-end">{{ number_format($i->price, 0, ',', '.') }}</td>
                <td class="text-end">{{ $i->qty }}</td>
                <td class="text-end">{{ number_format($i->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th></tr>
            <tr><td colspan="3" class="text-end">Paid</td><td class="text-end">Rp {{ number_format($transaction->paid, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="text-end">Change</td><td class="text-end">Rp {{ number_format($transaction->change, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('transactions.receipt', ['transaction' => $transaction, 'autoprint' => 1]) }}" target="_blank" class="btn btn-dark">Print Receipt</a>
</div></div>
@endsection
