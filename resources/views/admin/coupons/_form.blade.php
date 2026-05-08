<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Mã giảm giá <span class="text-danger">*</span></label>
        <input type="text" name="code"
               class="form-control font-monospace text-uppercase @error('code') is-invalid @enderror"
               value="{{ old('code', $coupon->code ?? '') }}"
               placeholder="VD: SUMMER20" required
               style="letter-spacing:2px;font-weight:bold">
        <small class="text-muted">Tự động chuyển thành chữ hoa</small>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Loại giảm giá <span class="text-danger">*</span></label>
        <select name="type" id="typeSelect" class="form-select @error('type') is-invalid @enderror" required>
            <option value="">-- Chọn loại --</option>
            <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>
                Phần trăm (%)
            </option>
            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>
                Số tiền cố định (đ)
            </option>
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Giá trị giảm <span class="text-danger">*</span></label>
        <div class="input-group">
            <input type="number" name="value"
                   class="form-control @error('value') is-invalid @enderror"
                   value="{{ old('value', $coupon->value ?? '') }}"
                   min="0" step="0.01" required>
            <span class="input-group-text" id="valueUnit">%</span>
        </div>
        <small class="text-muted" id="valueHint">Nhập số phần trăm (VD: 10 = giảm 10%)</small>
        @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Đơn hàng tối thiểu (đ)</label>
        <input type="number" name="min_order" class="form-control"
               value="{{ old('min_order', $coupon->min_order ?? 0) }}" min="0">
        <small class="text-muted">0 = không giới hạn</small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Số lần dùng tối đa</label>
        <input type="number" name="max_uses" class="form-control"
               value="{{ old('max_uses', $coupon->max_uses ?? '') }}" min="1"
               placeholder="Để trống = không giới hạn">
    </div>

    <div class="col-md-6">
        <label class="form-label">Ngày hết hạn</label>
        <input type="date" name="expires_at" class="form-control @error('expires_at') is-invalid @enderror"
               value="{{ old('expires_at', isset($coupon) && $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '') }}">
        <small class="text-muted">Để trống = không hết hạn</small>
        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Kích hoạt mã giảm giá</label>
        </div>
    </div>
</div>

@push('scripts')
<script>
const typeSelect = document.getElementById('typeSelect');
const valueUnit  = document.getElementById('valueUnit');
const valueHint  = document.getElementById('valueHint');

function updateUnit() {
    if (typeSelect.value === 'percent') {
        valueUnit.textContent = '%';
        valueHint.textContent = 'Nhập số phần trăm (VD: 10 = giảm 10%)';
    } else if (typeSelect.value === 'fixed') {
        valueUnit.textContent = 'đ';
        valueHint.textContent = 'Nhập số tiền giảm (VD: 50000 = giảm 50.000đ)';
    } else {
        valueUnit.textContent = '';
        valueHint.textContent = '';
    }
}

typeSelect.addEventListener('change', updateUnit);
updateUnit();

// Auto uppercase mã
document.querySelector('[name="code"]').addEventListener('input', function () {
    const pos = this.selectionStart;
    this.value = this.value.toUpperCase();
    this.setSelectionRange(pos, pos);
});
</script>
@endpush
