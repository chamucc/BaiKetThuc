@extends('layouts.admin')
@section('title', 'Sản phẩm')
@section('page-title', 'Quản lý sản phẩm')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="d-flex gap-2" method="GET">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm tên sản phẩm..." value="{{ request('search') }}" style="width:200px">
                <select name="category_id" class="form-select form-select-sm" style="width:160px">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary">Lọc</button>
                @if(request()->hasAny(['search','category_id']))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
                @endif
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-wine">
                <i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th class="text-end">Giá</th>
                        <th class="text-center">Tồn kho</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" width="44" height="44" style="object-fit:cover" class="rounded">
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <small class="text-muted">
                                        @if($product->is_new)<span class="badge badge-new me-1">Mới</span>@endif
                                        @if($product->is_featured)<span class="badge bg-warning text-dark">Nổi bật</span>@endif
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? '—' }}</td>
                        <td class="text-end">
                            @if($product->sale_price)
                                <span class="text-danger fw-semibold">{{ number_format($product->sale_price) }}đ</span><br>
                                <small class="text-muted text-decoration-line-through">{{ number_format($product->price) }}đ</small>
                            @else
                                {{ number_format($product->price) }}đ
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="{{ $product->stock <= 5 ? 'text-danger fw-bold' : '' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                {{ $product->is_active ? 'Hiện' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa sản phẩm này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có sản phẩm nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
