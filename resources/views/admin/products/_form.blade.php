@if($errors->any())<div class="alert alert-danger">Please fix the highlighted fields.</div>@endif
<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-body">
				<div class="form-group">
					<label for="name">Product name</label>
					<input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required maxlength="150">
					@error('name')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group">
					<label for="slug">URL slug</label>
					<input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $product->slug) }}" maxlength="170">
					<small class="form-text text-muted">Leave blank to make one from the name.</small>
					@error('slug')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group">
					<label for="short_description">Short description <span class="text-muted">(shown near the price)</span></label>
					<textarea name="short_description" id="short_description" rows="2" maxlength="500" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $product->short_description) }}</textarea>
					@error('short_description')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group mb-0">
					<label for="description">Full details</label>
					<textarea name="description" id="description" rows="8" maxlength="10000" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
					<small class="form-text text-muted">Plain text. Line breaks are kept.</small>
					@error('description')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header"><h3 class="card-title">Pricing and stock</h3></div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-4 form-group">
						<label for="price">Selling price (₹)</label>
						<input type="number" step="0.01" min="1" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
						@error('price')<p class="invalid-feedback">{{ $message }}</p>@enderror
					</div>
					<div class="col-md-4 form-group">
						<label for="compare_price">MRP (₹) <span class="text-muted">(optional)</span></label>
						<input type="number" step="0.01" min="0" name="compare_price" id="compare_price" class="form-control @error('compare_price') is-invalid @enderror" value="{{ old('compare_price', $product->compare_price) }}">
						<small class="form-text text-muted">Shown crossed out with the discount.</small>
						@error('compare_price')<p class="invalid-feedback">{{ $message }}</p>@enderror
					</div>
					<div class="col-md-4 form-group">
						<label for="stock">Stock quantity</label>
						<input type="number" min="0" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
						@error('stock')<p class="invalid-feedback">{{ $message }}</p>@enderror
					</div>
					<div class="col-md-4 form-group mb-0">
						<label for="sku">SKU <span class="text-muted">(optional)</span></label>
						<input type="text" name="sku" id="sku" maxlength="60" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}">
						@error('sku')<p class="invalid-feedback">{{ $message }}</p>@enderror
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card">
			<div class="card-body">
				<div class="form-group">
					<label for="category_id">Category</label>
					<select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
						<option value="">Select category</option>
						@foreach($categories as $c)
							<option value="{{ $c->id }}" @selected((string) old('category_id', $product->category_id) === (string) $c->id)>{{ $c->name }}{{ $c->status ? '' : ' (hidden)' }}</option>
						@endforeach
					</select>
					@error('category_id')<p class="invalid-feedback">{{ $message }}</p>@enderror
				</div>
				<div class="form-group">
					<label for="status">Visibility</label>
					<select name="status" id="status" class="form-control">
						<option value="1" @selected((string) old('status', (int) $product->status) === '1')>Visible in store</option>
						<option value="0" @selected((string) old('status', (int) $product->status) === '0')>Hidden</option>
					</select>
				</div>
				<div class="custom-control custom-switch mb-3">
					<input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
					<label class="custom-control-label" for="is_featured">Feature on the home page</label>
				</div>
				<div class="form-group mb-0">
					<label for="image">Image</label>
					@if($product->image)
						<div class="mb-2"><img src="{{ $product->imageUrl() }}" alt="" style="max-width:100%;border-radius:8px"></div>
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
	<button class="btn btn-primary" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
	<a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-2">Cancel</a>
</div>
