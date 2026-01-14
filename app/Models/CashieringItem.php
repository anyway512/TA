<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cashiering;
use App\Models\Product;
use App\Models\Service;

class CashieringItem extends Model
{
    use HasFactory;

    protected $table = 'cashiering_item';

    protected $fillable = ['cashiering_id', 'item_id', 'item_type', 'price', 'qty', 'total_price'];

    public function cashiering()
    {
        return $this->belongsTo(Cashiering::class, 'cashiering_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'item_id');
    }
}
