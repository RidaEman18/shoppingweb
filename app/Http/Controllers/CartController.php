<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
   
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $totals = $this->calculateTotals($cart);
        
        return view('cart.index', compact('cart', 'totals'));
    }

    
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $quantity = $request->input('quantity', 1);
        
        $cart = session()->get('cart', []);
        
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'quantity' => $quantity,
                'price' => $product->effective_price,
                'image' => !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop',
                'max_stock' => $product->stock,
            ];
        }

       
        if ($cart[$productId]['quantity'] > $product->stock) {
            $cart[$productId]['quantity'] = $product->stock;
            session()->put('cart', $cart);
            return back()->with('error', "Only {$product->stock} items are available in stock.");
        }

        session()->put('cart', $cart);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart_count' => count($cart),
            ]);
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    
     
    public function update(Request $request)
    {
        $productId = $request->input('id');
        $quantity = $request->input('quantity');
        
        if (!$productId || !$quantity) {
            return response()->json(['success' => false, 'message' => 'Invalid parameters.']);
        }
        
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($quantity > $product->stock) {
                return response()->json([
                    'success' => false, 
                    'message' => "Only {$product->stock} items are in stock."
                ]);
            }
            
            $cart[$productId]['quantity'] = $quantity;
            session()->put('cart', $cart);
            
            $totals = $this->calculateTotals($cart);
            $itemTotal = number_format($cart[$productId]['price'] * $quantity, 2);
            
            return response()->json([
                'success' => true,
                'item_total' => $itemTotal,
                'subtotal' => number_format($totals['subtotal'], 2),
                'shipping' => $totals['shipping'] == 0 ? 'Free' : '$' . number_format($totals['shipping'], 2),
                'total' => number_format($totals['total'], 2),
                'message' => 'Cart updated successfully!'
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Product not in cart.']);
    }

    
    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        return back()->with('success', 'Product removed from cart.');
    }

    
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    
    protected function calculateTotals($cart)
    {
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
       
        $shipping = ($subtotal > 50 || $subtotal == 0) ? 0.00 : 5.00;
        $total = $subtotal + $shipping;
        
        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }
}
