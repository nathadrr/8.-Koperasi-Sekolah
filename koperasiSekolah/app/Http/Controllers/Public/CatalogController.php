<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $categories = Category::withCount('products')->get();$featuredProducts = Product::with('category')
            ->latest()
            ->take(8)
            ->get();

        return view('public.home', compact('categories', 'featuredProducts'));
    }

    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();$query = Product::with('category');

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "\%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id',$request->category);
        }

        $products =$query->latest()->paginate(12)->withQueryString();

        return view('public.explore', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');$relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('public.show', compact('product', 'relatedProducts'));
    }
}