<?php

namespace App\Models;

use App\Models\Minuman;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'minuman_id',
        'qty',
        'total_price',
        'payment',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function minuman()
    {
        return $this->belongsTo(Minuman::class);
    }
}
