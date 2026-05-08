<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email ?? '') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Mật khẩu {{ isset($isEdit) ? '' : '*' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
               {{ isset($isEdit) ? '' : 'required' }} placeholder="{{ isset($isEdit) ? 'Để trống nếu không đổi' : '' }}">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Xác nhận mật khẩu</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Vai trò <span class="text-danger">*</span></label>
        <select name="role" class="form-select" required>
            <option value="0" {{ old('role', $user->role ?? 0) == 0 ? 'selected' : '' }}>Khách hàng</option>
            <option value="1" {{ old('role', $user->role ?? 0) == 1 ? 'selected' : '' }}>Admin</option>
        </select>
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tài khoản hoạt động</label>
        </div>
    </div>
</div>
