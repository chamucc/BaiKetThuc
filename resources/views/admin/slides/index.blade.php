@extends('layouts.admin')
@section('title', 'Slides')
@section('page-title', 'Quản lý Slides')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.slides.create') }}" class="btn btn-sm btn-wine">
                <i class="bi bi-plus-lg me-1"></i>Thêm slide
            </a>
        </div>

        @if($slides->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-images" style="font-size:3rem"></i>
                <p class="mt-2">Chưa có slide nào.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">Thứ tự</th>
                        <th>Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Phụ đề</th>
                        <th>Link</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slides as $slide)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $slide->order }}</td>
                        <td>
                            @if($slide->image)
                                <img src="{{ Storage::url($slide->image) }}"
                                     style="width:140px;height:70px;object-fit:cover"
                                     class="rounded border">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:140px;height:70px">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $slide->title }}</td>
                        <td class="text-muted small">{{ $slide->subtitle ?? '—' }}</td>
                        <td>
                            @if($slide->link)
                                <a href="{{ $slide->link }}" target="_blank" class="small text-truncate d-block" style="max-width:120px">
                                    {{ $slide->link }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.slides.toggle', $slide) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="badge border-0 bg-{{ $slide->is_active ? 'success' : 'secondary' }}"
                                        style="cursor:pointer;font-size:.8rem;padding:.4em .7em"
                                        title="Nhấn để {{ $slide->is_active ? 'ẩn' : 'hiện' }}">
                                    {{ $slide->is_active ? 'Hiện' : 'Ẩn' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.slides.edit', $slide) }}"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Xóa slide này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
