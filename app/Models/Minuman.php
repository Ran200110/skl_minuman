<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class Minuman extends Model
{
    protected $fillable =['name', 'description', 'price', 'category_id'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    function orders() {
        return $this->hasMany(Order::class);
    }
}

