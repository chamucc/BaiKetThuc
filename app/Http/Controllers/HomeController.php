<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $slides      = Slide::where('is_active', true)->orderBy('order')->get();
        $categories  = Category::where('is_active', true)->get();
        $newProducts = Product::where('is_active', true)->where('is_new', true)
                        ->with('category')->latest()->take(8)->get();
        $saleProducts = Product::where('is_active', true)->whereNotNull('sale_price')
                        ->with('category')->latest()->take(8)->get();
        $featuredProducts = Product::where('is_active', true)->where('is_featured', true)
                        ->with('category')->latest()->take(8)->get();
        $allProducts = Product::where('is_active', true)->with('category')->latest()->paginate(12);

        return view('home', compact(
            'slides', 'categories', 'newProducts',
            'saleProducts', 'featuredProducts', 'allProducts'
        ));
    }

    public function search(Request $request)
    {
        $keyword    = $request->get('q', '');
        $categories = Category::where('is_active', true)->get();
        $products   = Product::where('is_active', true)
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->with('category')
            ->paginate(12);

        return view('search', compact('products', 'keyword', 'categories'));
    }

    public function category($slug)
    {
        $category   = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $categories = Category::where('is_active', true)->get();
        $products   = Product::where('category_id', $category->id)
                        ->where('is_active', true)
                        ->with('category')
                        ->paginate(12);

        return view('category', compact('category', 'products', 'categories'));
    }

    public function productDetail($slug)
    {
        $product    = Product::where('slug', $slug)->where('is_active', true)->with('category')->firstOrFail();
        $categories = Category::where('is_active', true)->get();
        $related    = Product::where('category_id', $product->category_id)
                        ->where('id', '!=', $product->id)
                        ->where('is_active', true)
                        ->take(4)->get();

        return view('product-detail', compact('product', 'related', 'categories'));
    }
}
