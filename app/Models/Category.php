<?php

namespace App\Models;

use App\Models\Minuman;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function minumans() {
        return $this->hasMany(Minuman::class);
    }
}

