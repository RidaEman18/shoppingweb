<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    public function index()
    {
        $categories = Category::all();
        $latestProducts = Product::latest()->take(8)->get();
        
        $bestSellingProducts = Product::whereNotNull('sale_price')
            ->orWhere('stock', '<', 30)
            ->take(8)
            ->get();

        return view('home', compact('categories', 'latestProducts', 'bestSellingProducts'));
    }

   
    public function about()
    {
        return view('about');
    }

    
    public function contact()
    {
        return view('contact');
    }

   
    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'message' => 'required|string|min:10',
        ]);

        Contact::create($request->all());

        return back()->with('success', 'Your message has been sent successfully! We will get back to you shortly.');
    }
}
