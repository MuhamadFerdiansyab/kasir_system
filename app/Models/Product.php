<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function formatPrice()
    {
        return 'Rp ' . number_format($this->price + 0, 0, ',', '.');
    }

    public function imageUrl(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, 'data:image')) {
                return $this->image;
            }

            return asset('storage/' . $this->image);
        }

        return $this->fallbackImageByName();
    }

    private function fallbackImageByName(): string
    {
        $name = strtolower(trim($this->name));

        $coffeeKeywords = [
            'kopi',
            'coffee',
            'teh',
            'tea',
            'latte',
            'espresso',
            'americano',
            'cappuccino',
            'susu',
            'milk',
            'jus',
            'juice',
            'minum',
            'air',
        ];

        foreach ($coffeeKeywords as $keyword) {
            if (str_contains($name, $keyword)) {
                return asset('images/product-coffee.svg');
            }
        }

        return asset('images/product-food.svg');
    }
}