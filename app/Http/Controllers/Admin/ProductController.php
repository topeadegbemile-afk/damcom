<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();

    // Search by product name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Filter by featured status
    if ($request->filled('featured')) {
        $query->where('featured', $request->featured);
    }

    $products = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    // Get categories for the filter dropdown
    $categories = Product::whereNotNull('category')
        ->where('category', '!=', '')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');

    return view('admin.products.index', compact(
        'products',
        'categories'
    ));
}

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'featured' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/products'),
                $filename
            );

            $validated['image'] = $filename;
        }

$validated['featured'] = $request->boolean('featured');

/*
|--------------------------------------------------------------------------
| Generate unique product slug
|--------------------------------------------------------------------------
*/

$baseSlug = Str::slug($validated['name']);
$slug = $baseSlug;
$count = 1;

while (Product::where('slug', $slug)->exists()) {
    $slug = $baseSlug . '-' . $count;
    $count++;
}

$validated['slug'] = $slug;

Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'featured' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {

            if (
                $product->image &&
                file_exists(public_path('images/products/' . $product->image))
            ) {
                unlink(public_path('images/products/' . $product->image));
            }

            $image = $request->file('image');

            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/products'),
                $filename
            );

            $validated['image'] = $filename;
        }

        $validated['featured'] = $request->boolean('featured');

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if (
            $product->image &&
            file_exists(public_path('images/products/' . $product->image))
        ) {
            unlink(public_path('images/products/' . $product->image));
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}

