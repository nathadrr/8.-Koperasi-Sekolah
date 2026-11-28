<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Halaman Utama (Landing Page) - Bebas diakses semua role termasuk Admin & Super Admin
    public function home()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with('category')
            ->latest()
            ->take(8)
            ->get();

        return view('public.home', compact('categories', 'featuredProducts'));
    }

    // Halaman Katalog Barang (/explore) - Bebas diakses semua role termasuk Admin & Super Admin
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        return view('public.explore', compact('products', 'categories'));
    }
}