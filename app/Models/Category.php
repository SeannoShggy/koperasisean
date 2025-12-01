<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // kalau pakai timestamps (created_at, updated_at) default sudah true
    // protected $table = 'categories'; // biasanya tidak perlu di-set

    protected $fillable = [
        'name',
        'slug',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
