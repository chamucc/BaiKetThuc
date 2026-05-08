<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
                        ->with('product.category')
                        ->latest()
                        ->get();
        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggle($productId)
    {
        $product = Product::findOrFail($productId);
        $existing = Wishlist::where('user_id', Auth::id())
                        ->where('product_id', $productId)
                        ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Đã xóa "' . $product->name . '" khỏi danh sách yêu thích.';
        } else {
            Wishlist::create(['user_id' => Auth::id(), 'product_id' => $productId]);
            $message = 'Đã thêm "' . $product->name . '" vào danh sách yêu thích!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function remove($id)
    {
        Wishlist::where('id', $id)->where('user_id', Auth::id())->delete();
        return redirect()->back()->with('success', 'Đã xóa khỏi danh sách yêu thích.');
    }
}
