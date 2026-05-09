<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';

    protected $fillable = [
        'product_name',
        'description',
        'price',
        'product_image',
    ];

    public function branch()
    {
        return $this->belongsToMany(Branch::class)->withPivot('stock')
            ->withTimestamps();
    }
}
