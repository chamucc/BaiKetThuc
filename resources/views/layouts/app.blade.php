<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WineShop - Rượu Vang Cao Cấp')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #fafafa; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: #7b1c2e !important; }
        .navbar { background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .btn-wine { background: #7b1c2e; color: #fff; border: none; }
        .btn-wine:hover { background: #5a1320; color: #fff; }
        .product-card { transition: transform .2s, box-shadow .2s; border: none; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
        .product-card img { height: 200px; object-fit: cover; width: 100%; }
        .badge-sale { background: #e74c3c; }
        .badge-new  { background: #27ae60; }
        footer { background: #2c1a1a; color: #ccc; }
        footer a { color: #ccc; text-decoration: none; }
        footer a:hover { color: #fff; }
        .cart-count { background: #e74c3c; color: #fff; border-radius: 50%; padding: 1px 6px; font-size: .7rem; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-cup-hot-fill me-1"></i>WineShop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            {{-- Search --}}
            <form class="d-flex mx-auto" style="width:340px" action="{{ route('search') }}" method="GET">
                <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm sản phẩm..."
                       value="{{ request('q') }}">
                <button class="btn btn-wine" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 fs-5"></i>
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Admin
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            @if(auth()->user()->avatar)
                                <img src="{{ Storage::url(auth()->user()->avatar) }}" class="rounded-circle" width="28" height="28" style="object-fit:cover">
                            @else
                                <i class="bi bi-person-circle fs-5"></i>
                            @endif
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>Hồ sơ</a></li>
                            <li><a class="dropdown-item" href="{{ route('customer.orders') }}"><i class="bi bi-bag me-2"></i>Đơn hàng</a></li>
                            <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2"></i>Yêu thích</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                    <li class="nav-item"><a class="btn btn-wine btn-sm ms-1" href="{{ route('register') }}">Đăng ký</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- Flash messages --}}
<div class="container mt-2">
    @foreach(['success','error','warning','info'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show" role="alert">
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach
</div>

{{-- Main content --}}
@yield('content')

{{-- Footer --}}
<footer class="mt-5 py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold"><i class="bi bi-cup-hot-fill me-1"></i>WineShop</h5>
                <p class="small">Chuyên cung cấp rượu vang cao cấp nhập khẩu từ các vùng nổi tiếng thế giới.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Liên kết nhanh</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
                    @auth
                        <li><a href="{{ route('customer.orders') }}">Đơn hàng của tôi</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Liên hệ</h6>
                <p class="small mb-1"><i class="bi bi-telephone me-1"></i> 0123 456 789</p>
                <p class="small mb-1"><i class="bi bi-envelope me-1"></i> info@wineshop.vn</p>
                <p class="small"><i class="bi bi-geo-alt me-1"></i> 123 Đường ABC, TP.HCM</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} WineShop. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
