@extends('layouts.kasir')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Products</h4>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>
<form class="row g-2 mb-3">
    <div class="col-md-8"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or code..."></div>
    <div class="col-md-3">
        <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1 d-grid"><button class="btn btn-outline-secondary">Go</button></div>
</form>
<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Code</th><th>Name</th><th>Category</th><th class="text-end">Price</th><th class="text-end">Stock</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $p->code }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category?->name ?? '—' }}</td>
            <td class="text-end">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td class="text-end">{{ $p->stock }}</td>
            <td class="text-end">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No products yet.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
