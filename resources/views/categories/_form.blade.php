@csrf
<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
