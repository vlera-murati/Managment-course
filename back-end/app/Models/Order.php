<?php

namespace App\Models;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $table="orders";

   protected $fillable=[
    "phone",
    "user_id",
    "address",
    "country",
    "city",
    "zip",
    "notes"
 ];

 public function user()
 {
    return $this->belongsTo(User::class);
 }

 public function products()
 {
       return $this->belongsToMany(Product::class);
 }
}
