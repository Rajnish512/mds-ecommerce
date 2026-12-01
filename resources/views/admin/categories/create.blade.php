@extends('admin.sections.layout')
@section('content')
<div class="content-wrapper">
				<!-- Content Header (Page header) -->
				<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Create Category</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="categories.html" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">
					    <form action="{{route('categories.store')}}" method="post" id="categoryForm" name="categoryForm"  >
						<div class="card">
							<div class="card-body">								
								<div class="row">
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" name="name" id="name" class="form-control" placeholder="Name">
											<p id="names"  class="invalid-feedback" > </p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="slug">Slug</label>
											<input type="text" name="slug" id="slug"  class="form-control" placeholder="Slug">	
											<p id="slug"  class="invalid-feedback" > </p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="status">Status</label>
											<select name="status"  id="status" class="form-control"  >
											    <option value="1">Active </option>
											    <option value="0">Block </option>
											</select>	
										</div>
									</div>
								</div>
							</div>							
						</div>
						<div class="pb-5 pt-3">
							<button class="btn btn-primary" type="submit" >Create</button>
							<a href="brands.html" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
						</form>
						
					</div>
					<!-- /.card -->
				</section>
				<!-- /.content -->
			</div>


@endsection
@section('script')
<script>
 $("#categoryForm").on("submit", function(e){
      e.preventDefault();

      var formData = new FormData(this);
      var element = new FormData(this);
      $.ajax({
        url : "{{route('categories.store')}}",
        type : "POST",
        data : formData,
        contentType : false,
        processData: false,
        success: function(data){
        console.log(data);
        }, error: function(jqXHR, exeption){
            if(jqXHR.responseJSON.errors.name){
            $('#names').html(jqXHR.responseJSON.errors.name);
            }
            else{
                
            }
            if(jqXHR.responseJSON.errors.slug){
            $('#slug').html(jqXHR.responseJSON.errors.slug);
            }
            else{
                
            }
        }
      });
    });
</script>
@endsection
