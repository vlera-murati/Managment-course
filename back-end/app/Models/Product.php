<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Review;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table="products";
    protected $fillable=[
        "name",
        "qty",
        "price",
        "description",
        "image"
    ];

    public function review()
    {
        return $this->hasMany(Review::class);
    }
    
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class);
    }
}
