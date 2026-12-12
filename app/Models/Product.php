<?php

namespace App\Models;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "slug",
        "description",
        "price",
        "stock",
        "is_active",
        "image",
        "category_id",
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateUniqueSlug($name, ?Product $product = null)
{
    $originalSlug = Str::slug($name);
    $slug = $originalSlug;
    $count = 1;

    while (true) {
        $query = Product::where('slug', $slug);

        if ($product) {
            $query->where('id', '!=', $product->id);
        }

        if (!$query->exists()) {
            break;
        }

        $slug = "{$originalSlug}-{$count}";
        $count++;
    }

    return $slug;
}
    
    #[Scope]
    public function scopeActive($query)
        {
        return $query->where('is_active', 1);
    }
    
    #[Scope]
    public function scopeInactive($query)
    {
        return $query->where('is_active', 0);
    }

    #[Scope]    
    public function scopeSearch($query,$search)
    {
        return $query->where('name', 'like', '%' . $search . '%');
    }

    #[Scope]    
    public function scopeCategory($query,$category_id)
    {
        return $query->where('category_id', $category_id);
    }
    
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeAvailable($query)
    {
        return $query->active()->where(function ($query) {
            $query->WhereNull('category_id')
                ->orWhereHas('category', function ($query) {
                    $query->active();
                });
        });
    }

    public function isAvailable(): bool
    {

    return $this->is_active && ($this->category_id === null || $this->category?->is_active === true);

    }
}   
