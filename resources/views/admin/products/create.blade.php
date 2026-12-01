@extends('admin.sections.layout')
@section('title', 'New product')
@section('heading', 'New product')
@section('actions')<a href="{{ route('products.index') }}" class="btn btn-default">Back</a>@endsection

@section('content')
<form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
	@csrf
	@include('admin.products._form')
</form>
@endsection
