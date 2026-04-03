<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'price',
        'image'
    ];

    //create one-many inverse relationship between category and dishes
    public function category() {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // Dish.php
    protected $casts = [
        'price' => 'decimal:2',
    ];

}

