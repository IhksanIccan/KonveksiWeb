<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Field yang diizinkan untuk diisi secara massal (Mass Assignment)
    protected $fillable = [
        'name',
        'description',
        'price',
        'status', // Ditambahkan untuk mengganti min_order
        'image_url',
    ];
}