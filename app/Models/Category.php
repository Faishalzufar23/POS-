<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi (mass assignable)
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi: 1 Kategori punya banyak Produk
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
