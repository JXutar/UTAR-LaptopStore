@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:700px">
    <h3 class="mb-4">Add New Product</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Select --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Brand *</label>
                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                       value="{{ old('brand') }}" required>
                @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                       value="{{ old('model') }}" required>
                @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Price (RM) *</label>
                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price') }}" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', 0) }}" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">CPU</label>
                <input type="text" name="cpu" class="form-control" value="{{ old('cpu') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">GPU</label>
                <input type="text" name="gpu" class="form-control" value="{{ old('gpu') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">RAM (GB)</label>
                <input type="number" name="ram_gb" class="form-control" value="{{ old('ram_gb') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Storage</label>
                <input type="text" name="storage" class="form-control" value="{{ old('storage') }}" placeholder="e.g. 512GB SSD">
            </div>

            <div class="col-md-4">
                <label class="form-label">Screen Size</label>
                <input type="text" name="screen_size" class="form-control" value="{{ old('screen_size') }}" placeholder='e.g. 15.6"'>
            </div>

            <div class="col-md-6">
                <label class="form-label">OS</label>
                <input type="text" name="os" class="form-control" value="{{ old('os') }}" placeholder="e.g. Windows 11">
            </div>

            <div class="col-md-6">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection