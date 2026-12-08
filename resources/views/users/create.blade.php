@extends('layouts.kasir')
@section('content')
<h4>Add User</h4>
<div class="card card-body">
    <form action="{{ route('users.store') }}" method="POST">@include('users._form')</form>
</div>
@endsection
