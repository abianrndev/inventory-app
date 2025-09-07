<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic counts
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        
        // Stock calculations
        $totalStockValue = Product::whereNotNull('price')
            ->get()
            ->sum(function($product) {
                return $product->stock_quantity * $product->price;
            });
            
        // Low stock alerts
        $lowStockCount = Product::whereRaw('stock_quantity <= minimum_stock')->count();
        $outOfStockCount = Product::where('stock_quantity', 0)->count();
        $goodStockCount = Product::whereRaw('stock_quantity > minimum_stock')->count();
        
        // New products this month
        $newProductsThisMonth = Product::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
            
        // Today's movements
        $todayMovements = StockMovement::whereDate('created_at', Carbon::today())->count();
        
        // Stock by category (for chart)
        $stockByCategory = Category::select('categories.name')
            ->selectRaw('COALESCE(SUM(products.stock_quantity), 0) as total_quantity')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_quantity', 'desc')
            ->get();
            
        // Movement trend (last 7 days)
        $movementTrend = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $inQuantity = StockMovement::where('type', 'in')
                ->whereDate('created_at', $date)
                ->sum('quantity');
            $outQuantity = StockMovement::where('type', 'out')
                ->whereDate('created_at', $date)
                ->sum('quantity');
                
            $movementTrend->push([
                'date' => $date->format('M d'),
                'in_quantity' => $inQuantity,
                'out_quantity' => $outQuantity
            ]);
        }
        
        // Top products by stock value
        $topProducts = Product::whereNotNull('price')
            ->get()
            ->map(function($product) {
                return [
                    'name' => $product->name,
                    'stock_value' => $product->stock_quantity * $product->price
                ];
            })
            ->sortByDesc('stock_value')
            ->take(5)
            ->values();
        
        // Low stock products
        $lowStockProducts = Product::with('category')
            ->whereRaw('stock_quantity <= minimum_stock')
            ->limit(10)
            ->get();
            
        // Recent movements
        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Top products
        $topProductsList = Product::with('category')
            ->orderBy('stock_quantity', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories', 
            'totalUsers',
            'totalStockValue',
            'lowStockCount',
            'outOfStockCount',
            'goodStockCount',
            'newProductsThisMonth',
            'todayMovements',
            'stockByCategory',
            'movementTrend',
            'topProducts',
            'lowStockProducts',
            'recentMovements',
            'topProductsList'
        ));
    }
}