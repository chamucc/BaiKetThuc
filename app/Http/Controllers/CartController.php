<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getCart()
    {
        return session()->get('cart', []);
    }

    private function saveCart(array $cart)
    {
        session()->put('cart', $cart);
    }

    public function index()
    {
        $cart = $this->getCart();
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $qty     = max(1, (int) $request->get('quantity', 1));
        $cart    = $this->getCart();

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'price'    => $product->sale_price ?? $product->price,
                'image'    => $product->image,
                'quantity' => $qty,
            ];
        }

        $this->saveCart($cart);
        return redirect()->back()->with('success', 'Đã thêm "' . $product->name . '" vào giỏ hàng!');
    }

    public function update(Request $request)
    {
        $cart = $this->getCart();
        foreach ($request->quantities as $id => $qty) {
            if (isset($cart[$id])) {
                $qty = (int) $qty;
                if ($qty <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['quantity'] = $qty;
                }
            }
        }
        $this->saveCart($cart);
        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng!');
    }

    public function remove($id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);
        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function checkout()
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống!');
        }
        $subtotal    = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $couponCode  = session('coupon_code');
        $discount    = session('coupon_discount', 0);
        $shippingFee = $this->calcShipping($subtotal - $discount);
        $total       = $subtotal - $discount + $shippingFee;
        $user        = Auth::user();

        return view('cart.checkout', compact('cart', 'subtotal', 'discount', 'shippingFee', 'total', 'couponCode', 'user'));
    }

    public function applyCoupon(Request $request)
    {
        $code    = strtoupper(trim($request->coupon_code));
        $cart    = $this->getCart();
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon || !$coupon->isValid()) {
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn!');
        }
        if ($subtotal < $coupon->min_order) {
            return redirect()->back()->with('error', 'Đơn hàng tối thiểu ' . number_format($coupon->min_order) . 'đ để dùng mã này!');
        }

        $discount = $coupon->calculateDiscount($subtotal);
        session(['coupon_code' => $code, 'coupon_discount' => $discount]);
        return redirect()->route('cart.checkout')->with('success', 'Áp dụng mã giảm giá thành công! Giảm ' . number_format($discount) . 'đ');
    }

    public function removeCoupon()
    {
        session()->forget(['coupon_code', 'coupon_discount']);
        return redirect()->route('cart.checkout')->with('success', 'Đã xóa mã giảm giá.');
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
        ], [
            'customer_name.required'    => 'Vui lòng nhập họ tên.',
            'customer_email.required'   => 'Vui lòng nhập email.',
            'customer_phone.required'   => 'Vui lòng nhập số điện thoại.',
            'customer_address.required' => 'Vui lòng nhập địa chỉ.',
        ]);

        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống!');
        }

        $subtotal    = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $discount    = session('coupon_discount', 0);
        $shippingFee = $this->calcShipping($subtotal - $discount);
        $total       = $subtotal - $discount + $shippingFee;
        $couponCode  = session('coupon_code');

        $order = Order::create([
            'user_id'           => Auth::id(),
            'order_number'      => 'ORD-' . strtoupper(Str::random(8)),
            'customer_name'     => $request->customer_name,
            'customer_email'    => $request->customer_email,
            'customer_phone'    => $request->customer_phone,
            'customer_address'  => $request->customer_address,
            'subtotal'          => $subtotal,
            'discount'          => $discount,
            'shipping_fee'      => $shippingFee,
            'total'             => $total,
            'coupon_code'       => $couponCode,
            'note'              => $request->note,
            'status'            => 'new',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'],
                'subtotal'     => $item['price'] * $item['quantity'],
            ]);
        }

        // Update coupon usage
        if ($couponCode) {
            Coupon::where('code', $couponCode)->increment('used_count');
        }

        session()->forget(['cart', 'coupon_code', 'coupon_discount']);
        return redirect()->route('order.success', $order->order_number)->with('success', 'Đặt hàng thành công!');
    }

    public function orderSuccess($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                    ->where('user_id', Auth::id())
                    ->with('items')
                    ->firstOrFail();
        return view('cart.order-success', compact('order'));
    }

    private function calcShipping(float $amount): float
    {
        if ($amount >= 500000) return 0;
        if ($amount >= 200000) return 20000;
        return 35000;
    }
}
