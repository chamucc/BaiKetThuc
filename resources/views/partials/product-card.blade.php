<div class="col-6 col-md-4 col-lg-3">
    <div class="card product-card h-100">
        <div class="position-relative">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px">
                    <i class="bi bi-image text-secondary fs-1"></i>
                </div>
            @endif
            @if($product->is_new)
                <span class="badge badge-new position-absolute top-0 start-0 m-2">Mới</span>
            @endif
            @if($product->sale_price)
                <span class="badge badge-sale position-absolute top-0 end-0 m-2">-{{ $product->discount_percent }}%</span>
            @endif
        </div>
        <div class="card-body d-flex flex-column">
            <small class="text-muted">{{ $product->category->name ?? '' }}</small>
            <h6 class="card-title mt-1 mb-2">
                <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none">
                    {{ $product->name }}
                </a>
            </h6>
            <div class="mt-auto">
                @if($product->sale_price)
                    <span class="fw-bold text-danger">{{ number_format($product->sale_price) }}đ</span>
                    <small class="text-muted text-decoration-line-through ms-1">{{ number_format($product->price) }}đ</small>
                @else
                    <span class="fw-bold text-dark">{{ number_format($product->price) }}đ</span>
                @endif
                <div class="d-flex gap-1 mt-2">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button class="btn btn-wine btn-sm w-100">
                            <i class="bi bi-cart-plus me-1"></i>Thêm
                        </button>
                    </form>
                    @auth
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" title="Yêu thích">
                            <i class="bi bi-heart"></i>
                        </button>
                    </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
