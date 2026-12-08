@extends('layouts.kasir')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Categories</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Add Category</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Name</th><th class="text-end">Products</th><th></th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td class="text-end"><a href="{{ route('products.index', ['category' => $c->id]) }}">{{ $c->products_count }}</a></td>
            <td class="text-end">
                <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('categories.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted py-4">No categories yet.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
