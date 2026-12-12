<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user('sanctum');
        $isAdmin = $user?->hasRole('admin') ?? false;
        $inStock = $this->stock > 0;
    
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->when($isAdmin, $this->stock),
            'is_active' => $this->when($isAdmin, $this->is_active),
            'image' => $this->image,
            'in_stock' => $inStock,
            'category' => CategoryResource::make($this->whenLoaded('category')),
        ];
    }
}
