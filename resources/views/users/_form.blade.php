@csrf
<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" {{ isset($user) && $user->id === auth()->id() ? 'disabled' : '' }}>
            @foreach (\App\Models\User::ROLES as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role ?? 'cashier') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Password {{ isset($user) ? '(leave blank to keep)' : '' }}</label>
        <input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }} minlength="8">
    </div>
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
