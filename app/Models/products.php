<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;


class Products extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'main_image',
        'is_active',
    ];

    protected $appends = [
        'image_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->main_image)) {
            return asset('assets/img/products/default-electronics.jpg');
        }

        if (str_starts_with($this->main_image, 'http://') || str_starts_with($this->main_image, 'https://')) {
            return $this->main_image;
        }

        if (str_starts_with($this->main_image, 'assets/') || str_starts_with($this->main_image, 'img/')) {
            return asset($this->main_image);
        }

        if (Storage::disk('public')->exists($this->main_image)) {
            return asset('storage/' . $this->main_image);
        }

        return asset('assets/img/products/default-electronics.jpg');
    }
}
