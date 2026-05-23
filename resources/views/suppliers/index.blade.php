@extends('layouts.app')
@section('title', 'Suppliers')
@section('page-title', 'Suppliers')
@section('breadcrumb')<li class="breadcrumb-item active">Suppliers</li>@endsection
@section('page-actions')
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Supplier</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Name</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Stock Records</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($suppliers as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td class="fw-500">{{ $s->name }}</td>
                        <td>{{ $s->contact_person ?? '—' }}</td>
                        <td>{{ $s->phone ?? '—' }}</td>
                        <td>{{ $s->email ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $s->stocks_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-sm btn-outline-primary py-0 px-2"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('suppliers.destroy', $s) }}" onsubmit="return confirm('Delete this supplier?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-truck d-block mb-1 fs-4"></i>No suppliers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suppliers->hasPages())<div class="card-footer">{{ $suppliers->links() }}</div>@endif
</div>
@endsection
