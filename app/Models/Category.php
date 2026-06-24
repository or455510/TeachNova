<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Products;

class Category extends Model
{
    protected $fillable = [
        'name',
        'is_active',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Products::class);
    }
}
