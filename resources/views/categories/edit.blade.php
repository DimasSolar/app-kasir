@extends('layouts.kasir')
@section('content')
<h4>Edit Category</h4>
<div class="card card-body">
    <form action="{{ route('categories.update', $category) }}" method="POST">@method('PUT')@include('categories._form')</form>
</div>
@endsection
