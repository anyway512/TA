<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Cashiering extends Model
{
    use HasFactory;

    protected $table = 'cashiering';

    protected $fillable = ['no', 'date', 'user_id', 'data_status', 'transaction_price'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
