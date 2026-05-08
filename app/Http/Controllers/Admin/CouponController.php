<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::query();

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $coupons = $query->latest()->paginate(15);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'      => 'required|string|max:50|unique:coupons,code',
            'type'      => 'required|in:percent,fixed',
            'value'     => 'required|numeric|min:0',
            'min_order' => 'nullable|numeric|min:0',
            'max_uses'  => 'nullable|integer|min:1',
            'expires_at'=> 'nullable|date|after:today',
        ], [
            'code.required'   => 'Vui lòng nhập mã giảm giá.',
            'code.unique'     => 'Mã này đã tồn tại.',
            'type.required'   => 'Vui lòng chọn loại giảm giá.',
            'value.required'  => 'Vui lòng nhập giá trị giảm.',
            'expires_at.after'=> 'Ngày hết hạn phải sau hôm nay.',
        ]);

        Coupon::create([
            'code'       => strtoupper(trim($request->code)),
            'type'       => $request->type,
            'value'      => $request->value,
            'min_order'  => $request->min_order ?? 0,
            'max_uses'   => $request->max_uses,
            'used_count' => 0,
            'expires_at' => $request->expires_at,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Tạo mã giảm giá thành công!');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code'      => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'type'      => 'required|in:percent,fixed',
            'value'     => 'required|numeric|min:0',
            'min_order' => 'nullable|numeric|min:0',
            'max_uses'  => 'nullable|integer|min:1',
            'expires_at'=> 'nullable|date',
        ]);

        $coupon->update([
            'code'       => strtoupper(trim($request->code)),
            'type'       => $request->type,
            'value'      => $request->value,
            'min_order'  => $request->min_order ?? 0,
            'max_uses'   => $request->max_uses,
            'expires_at' => $request->expires_at,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Cập nhật mã giảm giá thành công!');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Đã xóa mã giảm giá!');
    }

    public function toggleActive(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã ' . ($coupon->is_active ? 'tắt' : 'bật') . ' mã ' . $coupon->code . '!');
    }
}
