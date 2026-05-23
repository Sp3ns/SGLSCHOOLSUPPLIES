@extends('layouts.app')
@section('title', 'Categories')
@section('page-title', 'Categories')
@section('breadcrumb')<li class="breadcrumb-item active">Categories</li>@endsection
@section('page-actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Category</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td class="fw-500">{{ $cat->name }}</td>
                        <td class="text-muted">{{ $cat->description ?? '—' }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $cat->products_count }} products</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary py-0 px-2"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-tags d-block mb-1 fs-4"></i>No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())<div class="card-footer">{{ $categories->links() }}</div>@endif
</div>
@endsection
