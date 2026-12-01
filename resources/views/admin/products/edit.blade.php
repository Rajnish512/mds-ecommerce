@extends('admin.sections.layout')
@section('title', 'Edit product')
@section('heading', 'Edit: '.$product->name)
@section('actions')
	@if($product->status)<a href="{{ route('product.show', $product) }}" target="_blank" rel="noopener" class="btn btn-default mr-1"><i class="fas fa-eye mr-1"></i> View in store</a>@endif
	<a href="{{ route('products.index') }}" class="btn btn-default">Back</a>
@endsection

@section('content')
<form action="{{ route('products.update', $product) }}" method="post" enctype="multipart/form-data">
	@csrf @method('PUT')
	@include('admin.products._form')
</form>
@endsection
