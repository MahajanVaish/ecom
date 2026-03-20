<?php

namespace App\Http\Controllers;
use  App\Models\Product;
use App\Models\Country;
use App\Models\State;
use App\Models\Cities;
use App\Models\Order;

use Illuminate\Http\Request;

class UserController extends Controller
{
// admin    
public function dashboard()
    {
        return view('dashboard');
    }   

    public function users()
    {
        $order = Order::all();
        return view('users', compact('order'));
    }

    public function toggleStatus($id)
{
    $product = Product::findOrFail($id);

    $product->status = $product->status == 1 ? 0 : 1;
    $product->save();

    return redirect()->back()->with('success', 'Status updated');
}
    // users

      public function index(){
    $products = Product::where('status', 1)
                   ->whereNotNull('product_image')
                   ->get();
    return view('user.theme.index', compact('products'));
}

public function addToCart($id){
    $product = Product::findOrFail($id);
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            'product_image'=> $product->product_image,
            'product_name' => $product->product_name,
            'product_price' => $product->product_price,
            'quantity' => 1
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Added to cart');
}

public function cart(){
    $cart = session()->get('cart', []);
    return view('products.cart', compact('cart'));
}

public function orderForm(){
    $data = Country::all();
    return view('products.orderForm', compact('data'));
}
  public function fetchState(Request $request)
    {
        $data['states'] = State::where("country_id", $request->country_id)
                                ->get(["name", "id"]);
  
        return response()->json($data);
    }

     public function fetchCity(Request $request)
    {
        $data['cities'] = Cities::where("state_id", $request->state_id)
                                    ->get(["name", "id"]);
                                      
        return response()->json($data);
    }


public function storeForm(Request $request){

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',  
        'address' => 'required',
        'country_id' => 'required',
        'state_id' => 'required',
        'city_id' => 'required',
    ]);

    $cart = session()->get('cart', []);
    $total = 0;
    
    foreach ($cart as $item) {
        $total += (int)$item['product_price'] * (int)$item['quantity'];
        }
        
    Order::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'country_id' => $request->country_id,
        'state_id' => $request->state_id,
        'city_id' => $request->city_id,
        'gender' => $request->gender,
        'hobbbies' => json_encode($request->hobbies),
        'total_amount' => $total, // ✅ अब जाएगा
        'status' => 'pending'
    ]);

    session()->forget('cart'); // optional but correct

    return redirect()->back()->with('success', 'Order placed successfully');
}

    

}
    