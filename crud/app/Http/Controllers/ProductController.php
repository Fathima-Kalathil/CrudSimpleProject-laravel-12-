<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //
    public function index(Request $request){
        $products=Product::get();
        return view('products.index',compact('products'));
    }

     public function create(Request $request){
        return view('products.create');
     }

      public function store(Request $request){
        $request->validate([
            "name"=>"required",
            "details"=>"required",
        ]);
        Product::create([
            "name"=>$request->name,
            "details"=>$request->details,
        ]);
        return redirect()->route('products.index')
        ->with('success','Product created successfully');
     }

      public function show(Product $product, $id){
        $product = Product::find($id);
        return view('products.show',compact('product'));

     }
      public function edit(Request $request, $id){
        $product = Product::find($id);
        return view('products.edit',compact('product'));

     }

     public function update(Request $request, $id){
        $request->validate([
            "name"=>"required",
            "details"=>"required",
        ]);
        $product = Product::find($id);
        $product->update([
            "name" => $request->name,
            "details" => $request->details

        ]);

        return redirect()->route('products.index')
        ->with('success','Product updated successfully');
     }

       public function destroy(Request $request, $id){
        Product::find($id)->delete();
        return redirect()->route('products.index')
        ->with('success','Product deleted successfully');
     }
}
