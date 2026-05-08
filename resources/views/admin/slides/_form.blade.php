<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
        <input type="text" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $slide->title ?? '') }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Thứ tự hiển thị</label>
        <input type="number" name="order" class="form-control"
               value="{{ old('order', $slide->order ?? 0) }}" min="0">
        <small class="text-muted">Số nhỏ hiển thị trước</small>
    </div>

    <div class="col-12">
        <label class="form-label">Phụ đề</label>
        <input type="text" name="subtitle" class="form-control"
               value="{{ old('subtitle', $slide->subtitle ?? '') }}"
               placeholder="Mô tả ngắn hiển thị dưới tiêu đề">
    </div>

    <div class="col-12">
        <label class="form-label">Link (khi click vào slide)</label>
        <input type="text" name="link" class="form-control"
               value="{{ old('link', $slide->link ?? '') }}"
               placeholder="VD: /category/ruou-vang-do">
    </div>

    <div class="col-12">
        <label class="form-label">
            Hình ảnh {{ isset($isEdit) ? '' : '<span class="text-danger">*</span>' }}
        </label>

        @if(isset($slide) && $slide->image)
            <div class="mb-2">
                <img src="{{ Storage::url($slide->image) }}"
                     class="rounded border"
                     style="max-height:160px;max-width:100%">
                <small class="text-muted d-block mt-1">Ảnh hiện tại — tải ảnh mới để thay thế</small>
            </div>
        @endif

        <input type="file" name="image"
               class="form-control @error('image') is-invalid @enderror"
               accept="image/*" id="imageInput"
               {{ isset($isEdit) ? '' : 'required' }}>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        {{-- Preview --}}
        <div id="previewWrap" class="mt-2 d-none">
            <img id="previewImg" src="" class="rounded border" style="max-height:160px">
        </div>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active"
                   id="is_active" value="1"
                   {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Hiển thị slide</label>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('imageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('previewWrap').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
