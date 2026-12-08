@php
    $width = in_array($store['paper_width'], [58, 80], true) ? $store['paper_width'] : 80;
    $rp = fn ($n) => number_format($n, 0, ',', '.');
    $date = $transaction->created_at->copy()->timezone($store['timezone']);
    $itemCount = $transaction->items->sum('qty');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaction->invoice_no }}</title>
    <style>
        @page { size: {{ $width }}mm auto; margin: 0; }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: #e9ecef; color: #000;
            font-family: "Courier New", Courier, monospace;
            font-size: {{ $width === 58 ? 11 : 12 }}px; line-height: 1.35;
        }
        .toolbar { display: flex; gap: 8px; justify-content: center; padding: 12px; font-family: system-ui, sans-serif; }
        .toolbar a, .toolbar button {
            padding: 6px 14px; border: 1px solid #343a40; border-radius: 4px; background: #fff;
            color: #212529; font: 14px system-ui, sans-serif; text-decoration: none; cursor: pointer;
        }
        .toolbar button { background: #212529; color: #fff; }
        .receipt { width: {{ $width }}mm; max-width: 100%; margin: 0 auto 24px; padding: 4mm 3mm; background: #fff; }
        .center { text-align: center; }
        .store { font-weight: bold; font-size: 1.25em; }
        .sep { border: 0; border-top: 1px dashed #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; gap: 8px; }
        .row .l { flex: 1; min-width: 0; word-break: break-word; }
        .row .r { white-space: nowrap; text-align: right; }
        .item { margin-bottom: 3px; }
        .item .name { word-break: break-word; }
        .bold { font-weight: bold; }
        .big { font-size: 1.15em; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .receipt { width: {{ $width }}mm; margin: 0; padding: 2mm 3mm; }
        }
    </style>
</head>
<body>
<div class="toolbar">
    <button type="button" onclick="window.print()">Print</button>
    <a href="{{ route('transactions.show', $transaction) }}">Back</a>
    <a href="{{ route('transactions.create') }}">New Transaction</a>
</div>

<div class="receipt">
    <div class="center">
        <div class="store">{{ $store['name'] }}</div>
        @if ($store['address'])<div>{{ $store['address'] }}</div>@endif
        @if ($store['phone'])<div>Telp: {{ $store['phone'] }}</div>@endif
    </div>

    <hr class="sep">

    <div class="row"><span class="l">No</span><span class="r">{{ $transaction->invoice_no }}</span></div>
    <div class="row"><span class="l">Tanggal</span><span class="r">{{ $date->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span class="l">Kasir</span><span class="r">{{ $transaction->user->name ?? '-' }}</span></div>

    <hr class="sep">

    @foreach ($transaction->items as $i)
        <div class="item">
            <div class="name">{{ $i->product->name ?? '(produk dihapus)' }}</div>
            <div class="row">
                <span class="l">{{ $i->qty }} x {{ $rp($i->price) }}</span>
                <span class="r">{{ $rp($i->subtotal) }}</span>
            </div>
        </div>
    @endforeach

    <hr class="sep">

    <div class="row"><span class="l">Jumlah item</span><span class="r">{{ $itemCount }}</span></div>
    <div class="row bold big"><span class="l">TOTAL</span><span class="r">Rp {{ $rp($transaction->total) }}</span></div>
    <div class="row"><span class="l">Bayar</span><span class="r">Rp {{ $rp($transaction->paid) }}</span></div>
    <div class="row"><span class="l">Kembali</span><span class="r">Rp {{ $rp($transaction->change) }}</span></div>

    <hr class="sep">

    <div class="center">{{ $store['footer'] }}</div>
</div>

@if ($autoprint)
<script>
    window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 200); });
</script>
@endif
</body>
</html>
