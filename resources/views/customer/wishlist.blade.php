@extends('layouts.app')
@section('title', 'Danh sách yêu thích')

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-heart me-2"></i>Danh sách yêu thích</h4>

    @if($wishlists->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-heart text-muted" style="font-size:3rem"></i>
            <p class="text-muted mt-3">Bạn chưa có sản phẩm yêu thích nào.</p>
            <a href="{{ route('home') }}" class="btn btn-wine">Khám phá sản phẩm</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($wishlists as $wishlist)
            @php $product = $wishlist->product; @endphp
            @if($product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="card-img-top" style="height:200px;object-fit:cover" alt="{{ $product->name }}">
                        @endif
                        <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Xóa"><i class="bi bi-heart-fill"></i></button>
                        </form>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted">{{ $product->category->name ?? '' }}</small>
                        <h6 class="mt-1 mb-2">
                            <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                        </h6>
                        <div class="mt-auto">
                            @if($product->sale_price)
                                <span class="fw-bold text-danger">{{ number_format($product->sale_price) }}đ</span>
                                <small class="text-muted text-decoration-line-through ms-1">{{ number_format($product->price) }}đ</small>
                            @else
                                <span class="fw-bold">{{ number_format($product->price) }}đ</span>
                            @endif
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2">
                                @csrf
                                <button class="btn btn-wine btn-sm w-100"><i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    @endif
</div>
@endsection
