@extends('admin.sections.layout')
@section('title', 'New category')
@section('heading', 'New category')
@section('actions')<a href="{{ route('categories.index') }}" class="btn btn-default">Back</a>@endsection

@section('content')
<form action="{{ route('categories.store') }}" method="post" enctype="multipart/form-data">
	@csrf
	@include('admin.categories._form')
</form>
@endsection
