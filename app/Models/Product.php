<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Brand;
use App\Models\PurchasingItem;
use App\Models\CashieringItem;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';

    protected $fillable = ['name', 'category_id', 'brand_id', 'price', 'code', 'unit', 'description', 'data_status'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function purchasingItems()
    {
        return $this->hasMany(PurchasingItem::class);
    }

    public function cashieringProductItems()
    {
        return $this->hasMany(CashieringItem::class, 'item_id') // <-- use correct FK column here
        ->where('item_type', 'product');
    }
}
