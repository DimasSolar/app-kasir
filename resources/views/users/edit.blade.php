@extends('layouts.kasir')
@section('content')
<h4>Edit User</h4>
<div class="card card-body">
    <form action="{{ route('users.update', $user) }}" method="POST">@method('PUT')@include('users._form')</form>
</div>
@endsection
