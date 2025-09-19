<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
protected $fillable = ['name', 'price', 'quantity', 'category', 'status', 'description', 'image'];
public function category()
{
    return $this->belongsTo(Category::class);
}
}
