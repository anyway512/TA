<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\PurchasingItem;

class Purchasing extends Model
{
    use HasFactory;

    protected $table = 'purchasing';

    protected $fillable = ['no', 'date', 'user_id', 'data_status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(PurchasingItem::class);
    }
}
