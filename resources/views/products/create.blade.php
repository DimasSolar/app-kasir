@extends('layouts.kasir')
@section('content')
<h4>Add Product</h4>
<div class="card card-body">
    <form action="{{ route('products.store') }}" method="POST">@include('products._form')</form>
</div>
@endsection
