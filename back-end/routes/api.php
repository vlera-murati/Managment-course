<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Http\Controllers\PayPalController;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Log;




Route::post("/register",[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

// Route::get('/paypal/checkout', [PayPalController::class, 'createTransaction'])->name('paypal.checkout');
// Route::get('/paypal/success', [PayPalController::class, 'successTransaction'])->name('paypal.success');
// Route::get('/paypal/cancel', [PayPalController::class, 'cancelTransaction'])->name('paypal.cancel');


Route::post("/search",function(Request $request){
$products=Product::where('name','like','%'.$request->input('query').'%')->get();
return response()->json($products);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user',[AuthController::class,'user']);
    Route::post('/logout',[AuthController::class,'logout']);

    Route::get('/orders', function (Request $request) {
    return $request->user()->orders()->get();
});


      Route::post("/review", function(Request $request){
        $request->validate([
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'product_id' => 'required|exists:products,id',
        ]);

        $review = Review::create([
            'review' => $request->review,
            'rating' => $request->rating,
            'user_id' => $request->user_id,
            'product_id' => $request->product_id
        ]);

        return response()->json($review, 200);
    });

Route::post('/orders', function (Request $request) {
    try {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'phone' => 'required|string',
            'address' => 'required|string',
            'country' => 'required|string',
            'city' => 'required|string',
            'zip' => 'required|string',
            'notes' => 'nullable|string',
            'products' => 'required|array',
            'products.*' => 'required|exists:products,id',
            'total' => 'required|numeric|min:0.01' // 👈 e reja
        ]);

     $order = Order::create([
            'user_id' => $request->user_id,
            'phone' => $request->phone,
            'address' => $request->address,
            'country' => $request->country,
            'city' => $request->city,
            'zip' => $request->zip,
            'notes' => $request->notes,
        ]);


        $order->products()->attach($request->products);

     $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

     $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.success'),
                "cancel_url" => route('paypal.cancel'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($request->total, 2, '.', '') // 👈 përdor totalin e frontend-it
                    ]
                ]
            ]
        ]);

    $approveLink = collect($response['links'])->firstWhere('rel', 'approve');

        if ($approveLink && isset($approveLink['href'])) {
            return response()->json([
                'order' => $order,
                'paypal_url' => $approveLink['href']
            ], 201);
        }
          return response()->json(['error' => 'PayPal approve URL not found.'], 500);
    } catch (\Exception $e) {
        Log::error('Order creation failed: '.$e->getMessage());
        return response()->json(['error' => 'Server error: '.$e->getMessage()], 500);
    }
});

   
});

 Route::get("/products",function(){
        return Product::all();
    });

  Route::get("/products/{id}", function($id){
    $product = Product::with('review')->findOrFail($id);
    return response()->json([
        "product" => $product,
        "review" => $product->review
    ]);
});




Route::get('/test-users', function () {
    return User::all();
});