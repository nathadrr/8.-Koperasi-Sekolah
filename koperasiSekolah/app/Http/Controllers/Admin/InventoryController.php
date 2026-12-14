<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    public function dashboard()
    {
        $periodStart = now()->startOfMonth()->subMonths(5);
        $monthlyTransactions = Transaction::query()
            ->where('created_at', '>=', $periodStart)
            ->get(['created_at', 'total_price', 'status'])
            ->groupBy(fn (Transaction $transaction): string => $transaction->created_at->format('Y-m'));

        $monthlySales = collect(range(0, 5))
            ->map(function (int $offset) use ($periodStart, $monthlyTransactions): array {
                $month = $periodStart->copy()->addMonths($offset);
                $transactions = $monthlyTransactions->get($month->format('Y-m'), collect());
                $paidTransactions = $transactions->whereIn('status', ['paid', 'completed']);

                return [
                    'label' => $month->translatedFormat('M Y'),
                    'revenue' => (float) $paidTransactions->sum('total_price'),
                    'paid' => $paidTransactions->count(),
                    'pending' => $transactions->where('status', 'pending')->count(),
                    'cancelled' => $transactions->where('status', 'cancelled')->count(),
                    'total' => $transactions->count(),
                ];
            });

        $maxMonthlyRevenue = max(1, (float) $monthlySales->max('revenue'));
        $maxMonthlyTransactions = max(1, (int) $monthlySales->max('total'));

        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'revenue' => Transaction::whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'lowStock' => Product::where('stock', '<=', 5)->count(),
        ];

        $recentTransactions = Transaction::with(['user', 'details.product'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentTransactions',
            'monthlySales',
            'maxMonthlyRevenue',
            'maxMonthlyTransactions'
        ));
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($catQuery) use ($search) {
                      $catQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.inventory.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $inventory)
    {
        $product = $inventory;
        $categories = Category::all();
        return view('admin.inventory.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = $inventory;

        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $product->image,
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $inventory)
    {
        $product = $inventory;
        if ($product->image && !str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.inventory.index')->with('success', 'Produk berhasil dihapus.');
    }
}