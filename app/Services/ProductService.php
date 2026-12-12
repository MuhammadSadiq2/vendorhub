<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductService
{
    private function deleteImageSafely(?string $imagePath): void
    {
        $isDefaultImage = ($imagePath === 'images/default-product.png');
        if (empty($imagePath) || $isDefaultImage){
            return;
        }

        try {
            $deleted = Storage::disk('public')->delete($imagePath);

            if (!$deleted){
                Log::warning('Product image not deleted', ['image_path' => $imagePath]);
            }

        } catch (Throwable $e) {
            Log::error('Error deleting product image', ['exception' => $e, 'image_path' => $imagePath]);
        }
    }

    public function create(array $validated): Product
    {
        $slug = Product::generateUniqueSlug($validated['name']);
        if(isset($validated['image']))
                {
                    $imagePath = $validated['image']->store('products','public');
                    if ($imagePath === false) {
                        throw new \RuntimeException('Failed to store product image.');
                    }
                    $validated['image'] = $imagePath;
                }else{
                    $validated['image'] = 'images/default-product.png';
                }
        try{
                $product = DB::transaction(function () use ($validated,$slug) {
                    $product = Product::create([
                        'name'=>$validated['name'],
                        'description'=>$validated['description'] ?? null,
                        'price'=>$validated['price'],
                        'stock'=>$validated['stock'],
                        'is_active'=>$validated['is_active'],
                        'image'=>$validated['image'],
                        'category_id'=>$validated['category_id'],
                        'slug'=>$slug,
                    ]);
                    return $product;
                });
            }catch(Throwable $e){

                $this->deleteImageSafely($validated['image']);
                throw $e;
            }
            return $product;
    }

    public function update(Product $product, array $validated): Product
    {
        $validated['slug'] = Product::generateUniqueSlug($validated['name'], $product);
        $oldImage = $product->image;
            if(isset($validated['image']))
            {
                $imagePath = $validated['image']->store('products','public');
                if ($imagePath === false) {
                    throw new \RuntimeException('Failed to store product image.');
                }
                $validated['image'] = $imagePath;
            }else{
                unset($validated['image']);
            }
            try{
                DB::transaction(function() use ($product,$validated)
                {
                if (!$product->update($validated)) {
                    throw new \RuntimeException('Failed to update product.');
                }
                });   
            }catch (Throwable $e) {
                if (isset($validated['image'])
                    && $validated['image'] !== $oldImage)
                {
                    $this->deleteImageSafely($validated['image']);
                }

                throw $e;
            }
            
            if(isset($validated['image'])
                && $oldImage !== $validated['image'])
            {
                $this->deleteImageSafely($oldImage);
            }
            return $product;
    }

    public function delete(Product $product): void
    {
        $imagePath = $product->image;
        DB::transaction(function() use ($product) {
            if(!$product->delete()) {
                    throw new \RuntimeException('Failed to delete product.');
                }
            });
        $this->deleteImageSafely($imagePath);
    }
}
