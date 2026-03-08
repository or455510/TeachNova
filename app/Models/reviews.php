<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reviews extends Model
{
    protected $fillable = ['name', 'email', 'product_id', 'content'];
    public function product()
    {
        return $this->belongsTo(Products::class);
    }


}
