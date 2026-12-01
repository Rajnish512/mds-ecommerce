@if($errors->any())<div class="alert alert-danger">Please fix the highlighted fields.</div>@endif
<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-body">
				<div class="form-group">
					<label for="name">Name</label>
					<input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required maxlength="100">
					@error('name')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group">
					<label for="slug">URL slug</label>
					<input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}" maxlength="120">
					<small class="form-text text-muted">Used in the web address. Leave blank to make one from the name.</small>
					@error('slug')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group">
					<label for="description">Description <span class="text-muted">(optional)</span></label>
					<textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" maxlength="1000">{{ old('description', $category->description) }}</textarea>
					@error('description')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card">
			<div class="card-body">
				<div class="form-group">
					<label for="status">Visibility</label>
					<select name="status" id="status" class="form-control">
						<option value="1" @selected((string) old('status', $category->status) === '1')>Visible in store</option>
						<option value="0" @selected((string) old('status', $category->status) === '0')>Hidden</option>
					</select>
				</div>
				<div class="form-group">
					<label for="sort_order">Display order</label>
					<input type="number" name="sort_order" id="sort_order" min="0" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
					<small class="form-text text-muted">Lower numbers appear first.</small>
				</div>
				<div class="form-group mb-0">
					<label for="image">Image</label>
					@if($category->image)
						<div class="mb-2"><img src="{{ $category->imageUrl() }}" alt="" style="max-width:100%;border-radius:8px"></div>
						<div class="custom-control custom-checkbox mb-2">
							<input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1">
							<label class="custom-control-label font-weight-normal" for="remove_image">Remove current image</label>
						</div>
					@endif
					<input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control-file @error('image') is-invalid @enderror">
					<small class="form-text text-muted">JPG, PNG or WebP, up to 4 MB. Square images look best.</small>
					@error('image')<p class="invalid-feedback d-block">{{ $message }}</p>@enderror
				</div>
			</div>
		</div>
	</div>
</div>
<div class="pb-5">
	<button class="btn btn-primary" type="submit">{{ $category->exists ? 'Save changes' : 'Create category' }}</button>
	<a href="{{ route('categories.index') }}" class="btn btn-outline-dark ml-2">Cancel</a>
</div>
