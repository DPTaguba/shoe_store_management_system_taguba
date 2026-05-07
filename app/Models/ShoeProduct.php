<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShoeProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'color',
        'stock_quantity',
        'price',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'decimal:1',
            'price' => 'decimal:2',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
