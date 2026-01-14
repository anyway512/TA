<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Purchasing;
use App\Models\Product;

class PurchasingItem extends Model
{
    use HasFactory;

    protected $table = 'purchasing_item';

    protected $fillable = ['purchasing_id', 'product_id', 'price', 'qty', 'total_price'];

    public function purchasing()
    {
        return $this->belongsTo(Purchasing::class, 'purchasing_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
