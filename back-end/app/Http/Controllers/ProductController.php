<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::all();
        return view("product.index",[
            "products"=>$products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("product.create",[
            "categories"=>Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "categories"=>"required",
            "name"=>"required",
            "qty"=>"required",
            "price"=>"required",
            "description"=>"required",
            "image"=>"required|file|mimes:jpg,png,webp,avif"
        ]);

        $image=$request->file("image");
        $file=time().$image->getClientOriginalName();
        $image->move("fotot",$file);

        $data=[...$request->except("_token","image","categories"),
            "image"=>$file
        ];

       $product=Product::create($data);
       $product->categories()->attach($request->categories);
        return redirect()->route("product.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products=Product::find($id);
        return view("product.show",[
            "products"=>$products
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products=Product::find($id);
        return view("product.edit",[
            "products"=>$products
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
    $product = Product::find($id);

    $data = $request->except("_token","image");

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $file = time() . $image->getClientOriginalName();
        $image->move(public_path('fotot'), $file);
        $data['image'] = $file;
    }

    $product->update($data);

    return redirect()->route("product.index");
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $product = Product::findOrFail($id);

    $product->categories()->detach();
    $product->orders()->detach();
    $product->review()->delete();

    $product->delete();

    return redirect()->route("product.index");
}

}
