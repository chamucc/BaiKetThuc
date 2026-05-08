<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - WineShop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; }
        .sidebar { width: 240px; min-height: 100vh; background: #2c1a1a; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar .brand { color: #fff; font-weight: 700; font-size: 1.3rem; padding: 1.2rem 1rem; border-bottom: 1px solid #4a2a2a; }
        .sidebar .nav-link { color: #ccc; padding: .6rem 1rem; border-radius: 6px; margin: 2px 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #7b1c2e; color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 240px; padding: 1.5rem; }
        .topbar { background: #fff; padding: .75rem 1.5rem; border-bottom: 1px solid #e0e0e0; margin: -1.5rem -1.5rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .stat-card { border-left: 4px solid; }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-cup-hot-fill me-2"></i>WineShop Admin</div>
    <nav class="nav flex-column mt-2 flex-grow-1">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam me-2"></i>Sản phẩm
        </a>
        <a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags me-2"></i>Danh mục
        </a>
        <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-bag-check me-2"></i>Đơn hàng
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i>Người dùng
        </a>
        <a class="nav-link {{ request()->routeIs('admin.slides*') ? 'active' : '' }}" href="{{ route('admin.slides.index') }}">
            <i class="bi bi-images me-2"></i>Slides
        </a>
        <a class="nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
            <i class="bi bi-ticket-perforated me-2"></i>Mã giảm giá
        </a>
    </nav>
    <div class="p-3 border-top border-secondary">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">{{ auth()->user()->name }}</span>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                <i class="bi bi-globe me-1"></i>Xem trang
            </a>
        </div>
    </div>

    @foreach(['success','error','warning','info'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show">
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
