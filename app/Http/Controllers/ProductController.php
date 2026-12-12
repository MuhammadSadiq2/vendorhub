<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\Gate;
use App\Services\ProductService;
use App\Http\Requests\ProductFilterRequest;
use App\Http\Requests\UpdateProductRequest;


class ProductController extends Controller
{
    public function __construct(
    private ProductService $productService
    ) {}

    public function index(ProductFilterRequest $request)
    {
        Gate::authorize('viewAny', Product::class);
        $filters = $request->filters();
        $user = $request->user();
        $query = Product::query();
        if (!$user?->hasRole('admin')) {
            $query->available();
        }
        $query->when($filters['status'] === '0', function ($query) {
            $query->inactive();
        })->when($filters['status'] === '1', function ($query) {
            $query->active();
        })->when($filters['search'], function ($query, $search){
            $query->search($search);
        })->when($filters['category_id'], function ($query, $category_id){
            $query->category($category_id);
        })->latest();
        $products = $query->paginate(10)->appends([
            'status' => $filters['status'],
            'search' => $filters['search'],
            'category_id' => $filters['category_id']
        ]);
        $categoryQuery = Category::query();
        if (!$user?->hasRole('admin')) {
            $categoryQuery->active();
        }
        $categories = $categoryQuery->get(['id', 'name']);
        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'status' => $filters['status'],
            'search' => $filters['search'],
            'category_id' => $filters['category_id']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Product::class);
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        Gate::authorize('create', Product::class);
        $validated = $request->validated();
        $this->productService->create($validated);

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        Gate::authorize('view', $product);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        Gate::authorize('update', $product);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);
        $validated = $request->validated();
        $this->productService->update($product, $validated);
        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);
        $this->productService->delete($product);
        return redirect()->route('products.index');
    }
}
