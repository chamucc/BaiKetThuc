<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Danh mục <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Giá gốc (đ) <span class="text-danger">*</span></label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $product->price ?? '') }}" min="0" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Giá khuyến mãi (đ)</label>
        <input type="number" name="sale_price" class="form-control @error('sale_price') is-invalid @enderror"
               value="{{ old('sale_price', $product->sale_price ?? '') }}" min="0">
        @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Tồn kho <span class="text-danger">*</span></label>
        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
               value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Xuất xứ</label>
        <input type="text" name="origin" class="form-control" value="{{ old('origin', $product->origin ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Độ cồn (%)</label>
        <input type="text" name="alcohol" class="form-control" value="{{ old('alcohol', $product->alcohol ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Dung tích</label>
        <input type="text" name="volume" class="form-control" placeholder="VD: 750ml" value="{{ old('volume', $product->volume ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label">Mô tả</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Hình ảnh</label>
        @if(isset($product) && $product->image)
            <div class="mb-2">
                <img src="{{ Storage::url($product->image) }}" height="80" class="rounded border">
                <small class="text-muted d-block">Ảnh hiện tại</small>
            </div>
        @endif
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label d-block">Tùy chọn</label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="is_new" id="is_new" value="1"
                   {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_new">Sản phẩm mới</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
                   {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_featured">Nổi bật</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Hiển thị</label>
        </div>
    </div>
</div>
