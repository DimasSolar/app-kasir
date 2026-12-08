@extends('layouts.kasir')
@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $params = ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')];
    $presets = [
        'Today' => [now()->format('Y-m-d'), now()->format('Y-m-d')],
        'Last 7 days' => [now()->subDays(6)->format('Y-m-d'), now()->format('Y-m-d')],
        'This month' => [now()->startOfMonth()->format('Y-m-d'), now()->format('Y-m-d')],
        'Last month' => [now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
    ];
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Sales Reports</h4>
    <div class="btn-group">
        <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', $params + ['type' => 'transactions']) }}">Export transactions (CSV)</a>
        <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', $params + ['type' => 'products']) }}">Export products (CSV)</a>
    </div>
</div>

<div class="card card-body mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-6 col-md-3"><label class="form-label">From</label><input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control"></div>
        <div class="col-6 col-md-3"><label class="form-label">To</label><input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control"></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary">Apply</button></div>
        <div class="col-md-4 d-flex flex-wrap gap-1 justify-content-md-end">
            @foreach ($presets as $label => $range)
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('reports.index', ['from' => $range[0], 'to' => $range[1]]) }}">{{ $label }}</a>
            @endforeach
        </div>
    </form>
</div>

<p class="text-muted">{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card card-body"><div class="text-muted small">Revenue</div><div class="fs-4 fw-bold">{{ $rp($summary['revenue']) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="card card-body"><div class="text-muted small">Transactions</div><div class="fs-4 fw-bold">{{ $summary['transactions'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="card card-body"><div class="text-muted small">Items sold</div><div class="fs-4 fw-bold">{{ $summary['items_sold'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="card card-body"><div class="text-muted small">Average per transaction</div><div class="fs-4 fw-bold">{{ $rp($summary['average']) }}</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6"><div class="card h-100">
        <div class="card-header">Daily sales</div>
        <div class="table-responsive"><table class="table table-sm mb-0">
            <thead><tr><th>Date</th><th class="text-end">Transactions</th><th class="text-end">Revenue</th></tr></thead>
            <tbody>
            @forelse ($daily as $d)
                <tr><td>{{ \Illuminate\Support\Carbon::parse($d->date)->format('D, d M Y') }}</td><td class="text-end">{{ $d->count }}</td><td class="text-end">{{ $rp($d->revenue) }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No sales in this period.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div></div>
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">By category</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Category</th><th class="text-end">Qty</th><th class="text-end">Revenue</th></tr></thead>
                <tbody>
                @forelse ($categories as $c)
                    <tr><td>{{ $c->category }}</td><td class="text-end">{{ $c->qty }}</td><td class="text-end">{{ $rp($c->revenue) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">No data.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
        <div class="card">
            <div class="card-header">By cashier</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Cashier</th><th class="text-end">Transactions</th><th class="text-end">Revenue</th></tr></thead>
                <tbody>
                @forelse ($cashiers as $c)
                    <tr><td>{{ $c->name }}</td><td class="text-end">{{ $c->trx }}</td><td class="text-end">{{ $rp($c->revenue) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">No data.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Products sold</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Code</th><th>Product</th><th>Category</th><th class="text-end">Qty</th><th class="text-end">Revenue</th></tr></thead>
        <tbody>
        @forelse ($products as $p)
            <tr><td>{{ $p->code }}</td><td>{{ $p->name }}</td><td>{{ $p->category }}</td><td class="text-end">{{ $p->qty }}</td><td class="text-end">{{ $rp($p->revenue) }}</td></tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No sales in this period.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
