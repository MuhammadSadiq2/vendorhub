<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function addToCart(Request $request, Product $product)
    {
        if (!$product->isAvailable()) {
            abort(422, 'Product is not available');
        }

        $cart = $request->session()->get("cart",[]); 
    
        if(array_key_exists($product->id,$cart)){
            $cart[$product->id]++;
        }else{
            $cart[$product->id] =1;
        }
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    }

    public function index(Request $request)
    {
        $session = $request->session();
        $cart = $session->get('cart', []);
        $products = Product::with('category:id,is_active')
            ->whereKey(array_keys($cart))
            ->get();

        $existingCart = array_intersect_key($cart, array_flip($products->modelKeys()));
        $removedMissingItems = count($existingCart) < count($cart);

        if ($removedMissingItems) {
            $session->put('cart', $existingCart);
        }

        return view('cart.index', [
            'products' => $products,
            'cart' => $existingCart,
            'removedMissingItems' => $removedMissingItems,
        ]);
    }

    public function removeFromCart(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    }

    public function updateQuantity(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        $validated = $request->validate([
            'quantityStatus' => 'required|in:increase,decrease',
        ]);
        if(!array_key_exists($product->id, $cart)){
            abort(422, 'Product is not in cart');
        }
        if ($validated['quantityStatus'] == 'increase') {
            if(!$product->isAvailable()){
                abort(422, 'Product is not available');
            }
            $cart[$product->id]++;
        }elseif($validated['quantityStatus'] == 'decrease'){
            if($cart[$product->id] > 1){
                $cart[$product->id]--;
            }else{
                unset($cart[$product->id]);
            }
        }
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    
    }
}
