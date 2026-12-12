<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Gate;
use App\Services\ProductService;

class ProductApiController extends Controller
{
        public function __construct(
        private ProductService $productService
        ) {}

        public function index(Request $request)
        {
            $user = $request->user('sanctum');
            $query = Product::with('category:id,name,slug,is_active');

            if (!$user?->hasRole('admin')) {
                $query->available();
            }

            return ProductResource::collection($query->paginate(10));
        }
        
        public function show(Request $request, Product $product)
        {
            $user = $request->user('sanctum');

            $product->load('category:id,name,slug,is_active');

            if (Gate::forUser($user)->denies('view', $product)) {
                abort(404);
            }

            return new ProductResource($product);
        }

        public function store(StoreProductRequest $request){
            Gate::authorize('create', Product::class);
            $validated = $request->validated();
            $product = $this->productService->create($validated);
            $product->load('category');

            return (new ProductResource($product))->response()->setStatusCode(201);
        }

        public function update(UpdateProductRequest $request, Product $product)
        {
            Gate::authorize('update', $product);
            $validated = $request->validated();
            $product = $this->productService->update($product,$validated);
            $product->load('category');      
                 
            return new ProductResource($product);
        }   

        public function destroy(Product $product)
        {
            Gate::authorize('delete', $product);
            $this->productService->delete($product);
            return response()->json([
                'message' => 'Product deleted successfully',
            ],200);
        }
}
