@extends('layouts.kasir')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="d-flex justify-content-between mb-3">
    <h4>Dashboard</h4>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">Full reports</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card card-body">
        <div class="text-muted small">Sales today</div>
        <div class="fs-4 fw-bold">{{ $rp($today['revenue']) }}</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card card-body">
        <div class="text-muted small">Transactions today</div>
        <div class="fs-4 fw-bold">{{ $today['transactions'] }}</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card card-body">
        <div class="text-muted small">Sales this month</div>
        <div class="fs-4 fw-bold">{{ $rp($month['revenue']) }}</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card card-body">
        <div class="text-muted small">Transactions this month</div>
        <div class="fs-4 fw-bold">{{ $month['transactions'] }}</div>
    </div></div>
</div>

<div class="card mb-4"><div class="card-body">
    <h6 class="mb-3">Sales, last 7 days</h6>
    @php $max = max($days->max('total'), 1); @endphp
    <div class="d-flex align-items-end gap-2" style="height:170px">
        @foreach ($days as $d)
            <div class="flex-fill text-center small">
                <div class="text-muted" style="font-size:.7rem">{{ $d['total'] > 0 ? number_format($d['total'] / 1000, 0, ',', '.') . 'k' : '' }}</div>
                <div class="bg-primary rounded-top mx-auto" style="height: {{ round($d['total'] / $max * 110) }}px; min-height:2px; width:70%" title="{{ $rp($d['total']) }}"></div>
                <div class="text-muted mt-1">{{ $d['label'] }}</div>
            </div>
        @endforeach
    </div>
</div></div>

<div class="row g-3">
    <div class="col-lg-7"><div class="card h-100">
        <div class="card-header">Top products this month</div>
        <div class="table-responsive"><table class="table mb-0">
            <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Revenue</th></tr></thead>
            <tbody>
            @forelse ($topProducts as $p)
                <tr><td>{{ $p->name }}</td><td class="text-end">{{ $p->qty }}</td><td class="text-end">{{ $rp($p->revenue) }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No sales this month.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div></div>
    <div class="col-lg-5"><div class="card h-100">
        <div class="card-header">Low stock (≤ {{ $lowStockLimit }})
            @if ($lowStockCount > $lowStock->count())<span class="text-muted small">— showing {{ $lowStock->count() }} of {{ $lowStockCount }}</span>@endif
        </div>
        <ul class="list-group list-group-flush">
            @forelse ($lowStock as $p)
                <li class="list-group-item d-flex justify-content-between">
                    <a href="{{ route('products.edit', $p) }}" class="text-decoration-none">{{ $p->name }}</a>
                    <span class="badge {{ $p->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $p->stock }}</span>
                </li>
            @empty
                <li class="list-group-item text-muted">All products are well stocked.</li>
            @endforelse
        </ul>
    </div></div>
</div>
@endsection
