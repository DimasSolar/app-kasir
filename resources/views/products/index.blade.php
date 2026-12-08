@extends('layouts.kasir')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Products</h4>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>
<form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or code..."></form>
<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Code</th><th>Name</th><th class="text-end">Price</th><th class="text-end">Stock</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $p->code }}</td>
            <td>{{ $p->name }}</td>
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
        <tr><td colspan="5" class="text-center text-muted py-4">No products yet.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
