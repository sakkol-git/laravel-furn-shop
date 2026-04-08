<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\ProductCategory;

class Product extends Model
{
    //
    protected $table = 'products';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'price',
        'image',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'category' => ProductCategory::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
