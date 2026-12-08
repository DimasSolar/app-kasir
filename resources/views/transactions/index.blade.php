@extends('layouts.kasir')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Transactions</h4>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ New Transaction</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Invoice</th><th>Date</th><th>Cashier</th><th class="text-end">Items</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse ($transactions as $t)
        <tr>
            <td>{{ $t->invoice_no }}</td>
            <td>{{ $t->created_at->format('d M Y H:i') }}</td>
            <td>{{ $t->user->name ?? '-' }}</td>
            <td class="text-end">{{ $t->items_count }}</td>
            <td class="text-end">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
            <td class="text-end">
                <a href="{{ route('transactions.show', $t) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('transactions.receipt', ['transaction' => $t, 'autoprint' => 1]) }}" target="_blank" class="btn btn-sm btn-dark">Receipt</a>
                @if (auth()->user()->isAdmin())
                <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete and restore stock?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No transactions yet.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
