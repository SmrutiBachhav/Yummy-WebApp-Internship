<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'abouts'; 

    protected $fillable = [
        'img1',
        'description',
        'features',
        'subDescription',
        'bookContact',
        'video'
    ];
    
}
