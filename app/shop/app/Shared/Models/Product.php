<?php

namespace App\Shared\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'image'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
