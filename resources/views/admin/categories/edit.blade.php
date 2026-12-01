@extends('admin.sections.layout')
@section('title', 'Edit category')
@section('heading', 'Edit: '.$category->name)
@section('actions')<a href="{{ route('categories.index') }}" class="btn btn-default">Back</a>@endsection

@section('content')
<form action="{{ route('categories.update', $category) }}" method="post" enctype="multipart/form-data">
	@csrf @method('PUT')
	@include('admin.categories._form')
</form>
@endsection
