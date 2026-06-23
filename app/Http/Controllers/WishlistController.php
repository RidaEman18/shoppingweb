<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    
    public function index()
    {
        $wishlist = Wishlist::where('user_id', auth()->id())->with('product')->get();
        return view('wishlist.index', compact('wishlist'));
    }

    
    public function toggle(Request $request, $productId)
    {
        if (!auth()->check()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please login to save products.'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to save products.');
        }

        $userId = auth()->id();
        $wishlist = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($wishlist) {
            $wishlist->delete();
            $status = 'removed';
            $message = 'Product removed from wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            $status = 'added';
            $message = 'Product added to wishlist!';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    
    public function moveToCart($id)
    {
        $wishlistItem = Wishlist::where('user_id', auth()->id())->findOrFail($id);
        $productId = $wishlistItem->product_id;
        $product = Product::findOrFail($productId);

        if ($product->stock <= 0) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += 1;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'quantity' => 1,
                'price' => $product->effective_price,
                'image' => !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop',
                'max_stock' => $product->stock,
            ];
        }

        session()->put('cart', $cart);

        
        $wishlistItem->delete();

        return redirect()->route('cart.index')->with('success', 'Product moved to cart!');
    }

    
    public function remove($id)
    {
        $wishlistItem = Wishlist::where('user_id', auth()->id())->findOrFail($id);
        $wishlistItem->delete();

        return back()->with('success', 'Product removed from wishlist.');
    }
}
