@extends('layouts.kasir')
@section('content')
<h4>Add Category</h4>
<div class="card card-body">
    <form action="{{ route('categories.store') }}" method="POST">@include('categories._form')</form>
</div>
@endsection
