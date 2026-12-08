@extends('layouts.kasir')
@section('content')
<h4>Edit Product</h4>
<div class="card card-body">
    <form action="{{ route('products.update', $product) }}" method="POST">@method('PUT')@include('products._form')</form>
</div>
@endsection
