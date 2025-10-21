<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
  {
    return view('dashboard',[
        'categories'=>Category::count(),
        'products'=>Product::count(),
        'orders'=>Order::count()
    ]);
  }
}
