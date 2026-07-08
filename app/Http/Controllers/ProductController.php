<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ── Public: Homepage ──────────────────────────────────────────────
    public function home()
    {
        $featured      = Product::with('category')->latest()->take(8)->get();
        $categories    = Category::withCount('products')->get();
        $productCount  = Product::count();
        $categoryCount = Category::count();
        $orderCount    = \App\Models\Order::count();

        return view('products.home', compact(
            'featured', 'categories', 'productCount', 'categoryCount', 'orderCount'
        ));
    }

    // ── Public: Product listing with search, filters & sort ───────────
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search by name or brand
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Price range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Minimum RAM
        if ($request->filled('ram')) {
            $query->where('ram_gb', '>=', $request->ram);
        }

        // In-stock only
        if ($request->filled('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // Sort
        match ($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            'name_asc'   => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    // ── Public: Product detail page ────────────────────────────────────
    public function show(Product $product)
    {
        // Related: same category, exclude self, limit 4
        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    // ── Admin: Product list ────────────────────────────────────────────
    public function adminIndex()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    // ── Admin: Create form ─────────────────────────────────────────────
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // ── Admin: Store new product ───────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand'       => 'required|string|max:100',
            'model'       => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cpu'         => 'nullable|string|max:255',
            'gpu'         => 'nullable|string|max:255',
            'ram_gb'      => 'nullable|integer|min:1|max:256',
            'storage'     => 'nullable|string|max:100',
            'screen_size' => 'nullable|string|max:50',
            'os'          => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully.');
    }

    // ── Admin: Edit form ───────────────────────────────────────────────
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // ── Admin: Update product ──────────────────────────────────────────
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand'       => 'required|string|max:100',
            'model'       => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cpu'         => 'nullable|string|max:255',
            'gpu'         => 'nullable|string|max:255',
            'ram_gb'      => 'nullable|integer|min:1|max:256',
            'storage'     => 'nullable|string|max:100',
            'screen_size' => 'nullable|string|max:50',
            'os'          => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully.');
    }

    // ── Admin: Delete product ──────────────────────────────────────────
    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted.');
    }
}
