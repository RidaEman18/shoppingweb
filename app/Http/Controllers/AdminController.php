<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    
    public function dashboard()
    {
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();

        // Monthly sales data (current year)
        $monthlySales = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as sales')
            )
            ->where('status', '!=', 'cancelled')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('sales', 'month')
            ->toArray();

        
        $salesData = [];
        for ($i = 1; $i <= 12; $i++) {
            $salesData[] = $monthlySales[$i] ?? 0;
        }

        
        $recentOrders = Order::latest()->take(5)->get();

        
        $categoriesShare = Category::withCount('products')->get();

        return view('admin.dashboard', compact(
            'totalSales', 'totalProducts', 'totalOrders', 'totalCustomers', 
            'salesData', 'recentOrders', 'categoriesShare'
        ));
    }

    
    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'description' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('categories', 'public');

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => Storage::url($imagePath),
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:191',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => $request->image ?? $category->image,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category updated successfully.');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }

    
    public function products(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $products = $query->paginate(10);
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:191',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        
        $imagesArray = [];
        foreach ($request->file('images') as $imageFile) {
            $path = $imageFile->store('products', 'public');
            $imagesArray[] = Storage::url($path);
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock,
            'description' => $request->description,
            'images' => $imagesArray,
        ]);

        return back()->with('success', 'Product created successfully.');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:191',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'images' => 'required|string',
        ]);

        $imagesArray = array_map('trim', explode(',', $request->images));

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock,
            'description' => $request->description,
            'images' => $imagesArray,
        ]);

        return back()->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    
    public function orders()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', "Order status updated to '{$request->status}' successfully.");
    }

    public function printInvoice($id)
    {
        $order = Order::with(['items.product'])->findOrFail($id);
        return view('admin.invoice', compact('order'));
    }

    
    public function customers()
    {
       
        $customers = User::where('role', 'customer')
            ->withCount('orders')
            ->paginate(10);

        return view('admin.customers', compact('customers'));
    }

    public function editCustomer($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        return view('admin.customer_edit', compact('customer'));
    }

    public function updateCustomer(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'password' => 'nullable|string|min:6',
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;
        if ($request->filled('password')) {
            $customer->password = Hash::make($request->password);
        }
        $customer->save();

        return redirect()->route('admin.customers')->with('success', 'Customer profile updated successfully.');
    }

    public function deleteCustomer($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->delete();

        return back()->with('success', 'Customer account deleted successfully.');
    }

   
    public function reports()
    {
        // 1. Top 10 Best Selling P
        $topProducts = Product::leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->select('products.id', 'products.name', 'products.price', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as revenue'))
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderBy('units_sold', 'DESC')
            ->take(10)
            ->get();

        // 2. Top 10 Customers
        $topCustomers = User::leftJoin('orders', 'users.id', '=', 'orders.user_id')
            ->select('users.id', 'users.name', 'users.email', DB::raw('SUM(orders.total_amount) as total_spent'), DB::raw('COUNT(orders.id) as orders_count'))
            ->where('users.role', 'customer')
            ->where('orders.status', '!=', 'cancelled')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('total_spent', 'DESC')
            ->take(10)
            ->get();

        
        $salesStats = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(id) as count'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('status', '!=', 'cancelled')
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->take(15)
            ->get();

        return view('admin.reports', compact('topProducts', 'topCustomers', 'salesStats'));
    }

    public function exportReportCSV($type)
    {
        $filename = "report_{$type}_" . date('Ymd_His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($type) {
            $file = fopen('php://output', 'w');

            if ($type === 'products') {
                fputcsv($file, ['Product ID', 'Product Name', 'Price ($)', 'Units Sold', 'Total Revenue ($)']);
                
                $data = Product::leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->select('products.id', 'products.name', 'products.price', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as revenue'))
                    ->groupBy('products.id', 'products.name', 'products.price')
                    ->orderBy('units_sold', 'DESC')
                    ->get();

                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->name, $row->price, $row->units_sold ?? 0, $row->revenue ?? 0]);
                }
            } elseif ($type === 'customers') {
                fputcsv($file, ['Customer ID', 'Customer Name', 'Email', 'Total Spent ($)', 'Total Orders']);
                
                $data = User::leftJoin('orders', 'users.id', '=', 'orders.user_id')
                    ->select('users.id', 'users.name', 'users.email', DB::raw('SUM(orders.total_amount) as total_spent'), DB::raw('COUNT(orders.id) as orders_count'))
                    ->where('users.role', 'customer')
                    ->groupBy('users.id', 'users.name', 'users.email')
                    ->orderBy('total_spent', 'DESC')
                    ->get();

                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->name, $row->email, $row->total_spent ?? 0, $row->orders_count]);
                }
            } else {
                fputcsv($file, ['Date', 'Orders Completed', 'Revenue ($)']);
                $data = Order::select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('COUNT(id) as count'),
                        DB::raw('SUM(total_amount) as total')
                    )
                    ->where('status', '!=', 'cancelled')
                    ->groupBy('date')
                    ->orderBy('date', 'DESC')
                    ->get();

                foreach ($data as $row) {
                    fputcsv($file, [$row->date, $row->count, $row->total]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    
    public function backups()
    {
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $files = glob($backupDir . '/*.sql');
        $backups = [];
        
        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'size' => number_format(filesize($file) / 1024, 2) . ' KB',
                'created_at' => date('Y-m-d H:i:s', filemtime($file)),
            ];
        }

        
        usort($backups, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });

        return view('admin.backups', compact('backups'));
    }

    public function createBackup()
    {
        try {
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $filePath = $backupDir . '/' . $filename;
            
            $pdo = DB::connection()->getPdo();
            
            // Get all tables
            $tables = [];
            $result = $pdo->query("SHOW TABLES");
            while ($row = $result->fetch(\PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }

            $sql = "-- Database backup for Jenny Beauty & Jewelry Store\n";
            $sql .= "-- Created on " . date('Y-m-d H:i:s') . "\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                
               
                $createTableStmt = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
                $sql .= $createTableStmt['Create Table'] . ";\n\n";
                
                
                $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(\PDO::FETCH_ASSOC);
                if (count($rows) > 0) {
                    $sql .= "INSERT INTO `$table` VALUES ";
                    $valueLines = [];
                    foreach ($rows as $row) {
                        $values = [];
                        foreach ($row as $val) {
                            if (is_null($val)) {
                                $values[] = 'NULL';
                            } else {
                                $values[] = $pdo->quote($val);
                            }
                        }
                        $valueLines[] = "(" . implode(', ', $values) . ")";
                    }
                    $sql .= implode(",\n", $valueLines) . ";\n\n";
                }
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
            
            file_put_contents($filePath, $sql);

            return back()->with('success', "Database backup '{$filename}' created successfully.");

        } catch (\Exception $e) {
            return back()->with('error', "Backup failed: " . $e->getMessage());
        }
    }

    public function downloadBackup($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);
        if (file_exists($filePath)) {
            return response()->download($filePath);
        }
        return back()->with('error', 'File not found.');
    }

    public function deleteBackup($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);
        if (file_exists($filePath)) {
            unlink($filePath);
            return back()->with('success', 'Backup deleted.');
        }
        return back()->with('error', 'File not found.');
    }

    public function restoreBackup($filename)
    {
        try {
            $filePath = storage_path('app/backups/' . $filename);
            if (!file_exists($filePath)) {
                return back()->with('error', 'Backup file not found.');
            }

            $sql = file_get_contents($filePath);
            $pdo = DB::connection()->getPdo();

           
            $pdo->exec($sql);

            return back()->with('success', "Database restored successfully from '{$filename}'.");
        } catch (\Exception $e) {
            return back()->with('error', "Restore failed: " . $e->getMessage());
        }
    }
}
