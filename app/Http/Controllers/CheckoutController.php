<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
   
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping cart is empty.');
        }

        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping = ($subtotal > 50) ? 0.00 : 5.00;
        $total = $subtotal + $shipping;

        $totals = compact('subtotal', 'shipping', 'total');

        return view('checkout.index', compact('cart', 'totals'));
    }

    
    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping cart is empty.');
        }

        $request->validate([
            'full_name' => 'required|string|max:191',
            'address' => 'required|string|min:10',
            'email' => 'required|email|max:191',
            'cell_phone' => 'required|string|min:8|max:20',
            'work_phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date|before:today',
            'category_remarks' => 'nullable|string|max:1000',
        ]);

        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping = ($subtotal > 50) ? 0.00 : 5.00;
        $total_amount = $subtotal + $shipping;

        DB::beginTransaction();
        try {
            
            $order = Order::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'total_amount' => $total_amount,
                'status' => 'pending',
                'full_name' => $request->full_name,
                'address' => $request->address,
                'email' => $request->email,
                'cell_phone' => $request->cell_phone,
                'work_phone' => $request->work_phone,
                'dob' => $request->dob,
                'category_remarks' => $request->category_remarks,
            ]);

            
            foreach ($cart as $productId => $item) {
                $product = Product::findOrFail($productId);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Product '{$product->name}' does not have enough stock. Available: {$product->stock}.");
                }

               
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

           
            session()->forget('cart');

            
            if (auth()->check()) {
                return redirect()->route('customer.orders')->with('success', "Order placed successfully! Your Order ID is #{$order->id}.");
            } else {
                return redirect()->route('home')->with('success', "Order placed successfully! Your Order ID is #{$order->id}. An email has been sent to {$request->email}.");
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout failed: ' . $e->getMessage())->withInput();
        }
    }
}
