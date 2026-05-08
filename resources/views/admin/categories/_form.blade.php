<div class="mb-3">
    <label class="form-label">Tên danh mục <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Hình ảnh</label>
    @if(isset($category) && $category->image)
        <div class="mb-2">
            <img src="{{ Storage::url($category->image) }}" height="70" class="rounded border">
        </div>
    @endif
    <input type="file" name="image" class="form-control" accept="image/*">
</div>
<div class="form-check">
    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
           {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Hiển thị danh mục</label>
</div>
