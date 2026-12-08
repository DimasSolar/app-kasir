@extends('layouts.kasir')
@section('content')
<h4>Cashier</h4>
<form action="{{ route('transactions.store') }}" method="POST" class="card card-body">
    @csrf
    <table class="table align-middle" id="cart">
        <thead><tr><th style="width:50%">Product</th><th style="width:15%">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
        <tbody></tbody>
    </table>
    <div><button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()">+ Add item</button></div>
    <hr>
    <div class="row justify-content-end">
        <div class="col-md-5">
            <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong id="total">Rp 0</strong></div>
            <div class="my-3">
                <label class="form-label">Paid (Rp)</label>
                <input type="number" min="0" name="paid" id="paid" class="form-control" required oninput="calc()">
            </div>
            <div class="d-flex justify-content-between"><span>Change</span><span id="change">Rp 0</span></div>
            <button class="btn btn-success w-100 mt-3">Save Transaction</button>
        </div>
    </div>
</form>

@php
    $productData = $products->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => $p->price,
            'stock' => $p->stock,
        ];
    })->values();
@endphp
<script>
    const products = @json($productData);
    const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    let idx = 0;

    function addRow() {
        const i = idx++;
        const opts = products.map(p => `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">${p.name} — ${rp(p.price)} (stock ${p.stock})</option>`).join('');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[${i}][product_id]" class="form-select" onchange="calc()">${opts}</select></td>
            <td><input type="number" min="1" value="1" name="items[${i}][qty]" class="form-control" oninput="calc()"></td>
            <td class="text-end sub">Rp 0</td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove();calc()">&times;</button></td>`;
        document.querySelector('#cart tbody').appendChild(tr);
        calc();
    }

    function calc() {
        let total = 0;
        document.querySelectorAll('#cart tbody tr').forEach(tr => {
            const opt = tr.querySelector('select').selectedOptions[0];
            const qty = parseInt(tr.querySelector('input').value) || 0;
            const sub = opt ? opt.dataset.price * qty : 0;
            tr.querySelector('.sub').textContent = rp(sub);
            total += sub;
        });
        document.getElementById('total').textContent = rp(total);
        const paid = parseInt(document.getElementById('paid').value) || 0;
        document.getElementById('change').textContent = rp(Math.max(paid - total, 0));
    }

    if (products.length) addRow();
</script>
@endsection
