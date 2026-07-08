@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Categories</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Add Category</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description ?? '—' }}</td>
            <td>{{ $category->products_count }}</td>
            <td class="d-flex gap-1">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                      onsubmit="return confirm('Delete this category?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No categories yet.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
</div>
@endsection