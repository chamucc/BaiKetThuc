@extends('layouts.admin')
@section('title', 'Người dùng')
@section('page-title', 'Quản lý người dùng')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="d-flex gap-2" method="GET">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tên, email..." value="{{ request('search') }}" style="width:220px">
                <button class="btn btn-sm btn-outline-primary">Tìm</button>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Xóa</a>
                @endif
            </form>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-wine">
                <i class="bi bi-plus-lg me-1"></i>Thêm người dùng
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Người dùng</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th class="text-center">Vai trò</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" width="36" height="36" class="rounded-circle" style="object-fit:cover">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                                        <i class="bi bi-person-fill text-white small"></i>
                                    </div>
                                @endif
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $user->role === 1 ? 'danger' : 'primary' }}">
                                {{ $user->role === 1 ? 'Admin' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                {{ $user->is_active ? 'Hoạt động' : 'Khóa' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa người dùng này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có người dùng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
