@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:700px">
    <h3 class="mb-4">Edit Product: {{ $product->name }}</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Brand *</label>
                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                       value="{{ old('brand', $product->brand) }}" required>
                @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                       value="{{ old('model', $product->model) }}" required>
                @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $product->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Price (RM) *</label>
                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $product->price) }}" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', $product->stock) }}" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">CPU</label>
                <input type="text" name="cpu" class="form-control" value="{{ old('cpu', $product->cpu) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">GPU</label>
                <input type="text" name="gpu" class="form-control" value="{{ old('gpu', $product->gpu) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">RAM (GB)</label>
                <input type="number" name="ram_gb" class="form-control" value="{{ old('ram_gb', $product->ram_gb) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Storage</label>
                <input type="text" name="storage" class="form-control" value="{{ old('storage', $product->storage) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Screen Size</label>
                <input type="text" name="screen_size" class="form-control" value="{{ old('screen_size', $product->screen_size) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">OS</label>
                <input type="text" name="os" class="form-control" value="{{ old('os', $product->os) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Product Image</label>
                @if($product->image_path)
                    @php
                        $pp = ltrim($product->image_path, '/');
                        $pSrc = str_starts_with($pp, 'images/') ? '/' . $pp : Storage::url($pp);
                    @endphp
                    <div class="mb-2">
                        <img src="{{ $pSrc }}" height="80" class="rounded border">
                        <small class="text-muted d-block">Upload a new image to replace</small>
                    </div>
                @endif
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection