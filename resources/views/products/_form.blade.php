@csrf
<div class="mb-3">
    <label class="form-label">Code</label>
    <input name="code" class="form-control" value="{{ old('code', $product->code ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">— Uncategorized —</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? null) == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Price (Rp)</label>
        <input type="number" min="0" name="price" class="form-control" value="{{ old('price', $product->price ?? 0) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stock</label>
        <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </div>
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
