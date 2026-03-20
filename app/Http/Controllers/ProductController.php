<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function product(){
        return view('products.product');
    }

    public function addProducts(Request $request){
    $request->validate([
        'product_name' => 'required',
        'product_price' => 'required',
        'product_image' => 'required',
        'product_description' => 'required',
        'size' => 'required'
    ]);

    $imageName = time().'.'.$request->product_image->extension();
    // dd($imageName);
    $request->product_image->move(public_path('images') , $imageName);
    Product::create([
        'product_name' => $request->product_name,
        'product_price' => $request->product_price,
        'product_image' => $imageName,
        'product_description' => $request->product_description,
        'size' => $request->size
    ]);
    // dd($request->all());

    return redirect()->route('dashboard')->with('status', 'Product Added Successfully');
    }

    public function showPorducts(){
        $products = Product::whereNotNull('product_image')->get();
        return view('products.showProducts', compact('products'));
    }

    public function editProduct($id){
        $product = Product::findOrFail($id);
        return view('products.editProduct', compact('product'));
    }

    public function updateProduct(Request $request , Product $product){
        $request->validate([
            'product_name' => 'required',
            'product_price' => 'required',
            'product_description' => 'required',
            'size' => 'required'
        ]);
    
        if($request->hasFile('product_image')){
            $imageName = time().'.'.$request->product_image->extension();
            $request->product_image->move(public_path('images') , $imageName);
            $product->update([
                'product_image' => $imageName
            ]);
        }

        $product->update([
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'product_description' => $request->product_description,
            'size' => $request->size
        ]);

        // dd($request->all());
        return redirect()->route('dashboard')->with('status', 'Product Updated Successfully');
    } 

    public function deleteProduct($id){
        $product = Product::findOrFail($id);
        // dd($product);
        $product->delete();
        return redirect()->route('dashboard')->with('status', 'Product Deleted Successfully');
    }

        public function toggleStatus($id)
{
    $product = Product::findOrFail($id);

    $product->status = $product->status == 1 ? 0 : 1;
    $product->save();

    return redirect()->back()->with('success', 'Status updated');
}
}
