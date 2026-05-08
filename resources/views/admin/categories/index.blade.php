@extends('layouts.admin')
@section('title', 'Danh mục')
@section('page-title', 'Quản lý danh mục')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-wine">
                <i class="bi bi-plus-lg me-1"></i>Thêm danh mục
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Danh mục</th>
                        <th>Slug</th>
                        <th class="text-center">Sản phẩm</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($category->image)
                                    <img src="{{ Storage::url($category->image) }}" width="40" height="40" style="object-fit:cover" class="rounded">
                                @endif
                                <span class="fw-semibold">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td class="text-center">{{ $category->products_count }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }}">
                                {{ $category->is_active ? 'Hiện' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa danh mục này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có danh mục nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
</div>
@endsection
