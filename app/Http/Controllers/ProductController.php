<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::query();

       
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $category = Category::where('slug', $catSlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

       
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

       
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'rating':
                
                $query->leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
                    ->select('products.*')
                    ->groupBy('products.id')
                    ->orderByRaw('AVG(reviews.rating) DESC');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        
        $products = $query->paginate(9)->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with(['reviews.user', 'category'])->firstOrFail();
        
       
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    
    public function storeReview(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        if (!auth()->check()) {
            return back()->with('error', 'You must be logged in to write a review.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your feedback! Your review has been published.');
    }

    
    public function quickView($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category->name,
            'price' => number_format($product->price, 2),
            'sale_price' => $product->sale_price ? number_format($product->sale_price, 2) : null,
            'stock' => $product->stock,
            'description' => Str::limit($product->description, 180),
            'images' => $product->images,
            'rating' => $product->average_rating,
        ]);
    }
}
