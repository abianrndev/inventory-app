<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        // Summary stats for dashboard
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStockProducts = Product::whereRaw('stock_quantity <= minimum_stock')->count();
        $outOfStockProducts = Product::where('stock_quantity', 0)->count();
        
        // Recent movements (last 7 days)
        $recentMovements = StockMovement::with(['product', 'user'])
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Stock movements trend (last 30 days)
        $movementsTrend = StockMovement::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as stock_in'),
                DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as stock_out')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        // Top products by movement activity - FIXED VERSION
        $topProducts = DB::table('products')
            ->select(
                'products.id',
                'products.name', 
                'products.sku',
                'products.stock_quantity',
                DB::raw('COUNT(stock_movements.id) as movement_count')
            )
            ->leftJoin('stock_movements', 'products.id', '=', 'stock_movements.product_id')
            ->where(function($query) {
                $query->where('stock_movements.created_at', '>=', Carbon::now()->subDays(30))
                    ->orWhereNull('stock_movements.created_at');
            })
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.stock_quantity')
            ->having('movement_count', '>', 0)
            ->orderBy('movement_count', 'desc')
            ->limit(5)
            ->get();
        
        return view('reports.index', compact(
            'totalProducts', 
            'totalCategories', 
            'lowStockProducts', 
            'outOfStockProducts',
            'recentMovements',
            'movementsTrend',
            'topProducts'
        ));
    }

    public function stockReport(Request $request)
    {
        $query = Product::with('category');
        
        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by stock status
        if ($request->has('stock_status')) {
            switch ($request->stock_status) {
                case 'low':
                    $query->whereRaw('stock_quantity <= minimum_stock');
                    break;
                case 'out':
                    $query->where('stock_quantity', 0);
                    break;
                case 'good':
                    $query->whereRaw('stock_quantity > minimum_stock');
                    break;
            }
        }
        
        // Search by product name or SKU
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        
        // Sort options
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        switch ($sortBy) {
            case 'stock':
                $query->orderBy('stock_quantity', $sortOrder);
                break;
            case 'value':
                $query->orderByRaw("(stock_quantity * COALESCE(price, 0)) {$sortOrder}");
                break;
            default:
                $query->orderBy('name', $sortOrder);
        }
        
        $products = $query->paginate(15);
        $categories = Category::orderBy('name')->get();
        
        // Calculate totals
        $totalValue = Product::selectRaw('SUM(stock_quantity * COALESCE(price, 0)) as total')
            ->value('total') ?? 0;
        $totalItems = Product::sum('stock_quantity');
        
        return view('reports.stock-report', compact(
            'products', 
            'categories', 
            'totalValue', 
            'totalItems'
        ));
    }

    public function movementReport(Request $request)
    {
        $query = StockMovement::with(['product', 'user']);
        
        // Date range filter
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        
        $query->whereDate('created_at', '>=', $dateFrom)
              ->whereDate('created_at', '<=', $dateTo);
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Filter by product
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }
        
        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        $movements = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Summary calculations
        $summary = StockMovement::selectRaw('
                SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in,
                SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out,
                COUNT(*) as total_movements
            ')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->product_id, fn($q) => $q->where('product_id', $request->product_id))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->first();
        
        // Daily breakdown
        $dailyBreakdown = StockMovement::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as in_quantity'),
                DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as out_quantity'),
                DB::raw('COUNT(*) as movement_count')
            )
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->product_id, fn($q) => $q->where('product_id', $request->product_id))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $products = Product::select('id', 'name', 'sku')->orderBy('name')->get();
        $users = \App\Models\User::select('id', 'name')->orderBy('name')->get();
        
        return view('reports.movement-report', compact(
            'movements',
            'summary', 
            'dailyBreakdown',
            'products',
            'users',
            'dateFrom',
            'dateTo'
        ));
    }

    public function lowStockReport(Request $request)
    {
        $query = Product::with('category')
            ->whereRaw('stock_quantity <= minimum_stock');
            
        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by alert level
        if ($request->has('alert_level')) {
            switch ($request->alert_level) {
                case 'critical':
                    $query->where('stock_quantity', 0);
                    break;
                case 'low':
                    $query->where('stock_quantity', '>', 0)
                        ->whereRaw('stock_quantity <= minimum_stock');
                    break;
            }
        }
        
        // Sort by urgency (lowest stock first, then by shortage amount)
        $query->orderByRaw('CASE WHEN stock_quantity = 0 THEN 0 ELSE 1 END')
            ->orderBy('stock_quantity', 'asc')
            ->orderByRaw('(minimum_stock - stock_quantity) DESC');
        
        $products = $query->paginate(15);
        $categories = Category::orderBy('name')->get();
        
        // Urgency levels
        $critical = Product::where('stock_quantity', 0)->count();
        $low = Product::whereRaw('stock_quantity > 0 AND stock_quantity <= minimum_stock')->count();
        
        return view('reports.low-stock-report', compact(
            'products', 
            'categories', 
            'critical', 
            'low'
        ));
    }

    public function exportStock(Request $request)
    {
        // Simple CSV export for now
        $products = Product::with('category')->get();
        
        $filename = 'stock-report-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'SKU',
                'Product Name', 
                'Category',
                'Current Stock',
                'Minimum Stock',
                'Unit',
                'Status',
                'Stock Value'
            ]);
            
            foreach ($products as $product) {
                $status = 'Good';
                if ($product->stock_quantity == 0) {
                    $status = 'Out of Stock';
                } elseif ($product->stock_quantity <= $product->minimum_stock) {
                    $status = 'Low Stock';
                }
                
                fputcsv($file, [
                    $product->sku,
                    $product->name,
                    $product->category->name ?? 'No Category',
                    $product->stock_quantity,
                    $product->minimum_stock,
                    $product->unit ?? 'pcs',
                    $status,
                    number_format(($product->stock_quantity * ($product->price ?? 0)), 2)
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    public function exportMovements(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        
        $query = StockMovement::with(['product', 'user'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            
        // Apply filters
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }
        
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        $movements = $query->orderBy('created_at', 'desc')->get();
        
        $response = new StreamedResponse(function() use ($movements) {
            $handle = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($handle, [
                'Date',
                'Time',
                'Product Name',
                'SKU',
                'Movement Type',
                'Quantity',
                'Unit',
                'User',
                'Reason',
                'Notes'
            ]);
            
            foreach ($movements as $movement) {
                fputcsv($handle, [
                    $movement->created_at->format('Y-m-d'),
                    $movement->created_at->format('H:i:s'),
                    $movement->product->name,
                    $movement->product->sku,
                    ucfirst($movement->type),
                    $movement->quantity,
                    $movement->product->unit ?? 'N/A',
                    $movement->user->name,
                    $movement->reason ?? 'N/A',
                    $movement->notes ?? 'N/A'
                ]);
            }
            
            fclose($handle);
        });
        
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="movement-report-' . date('Y-m-d') . '.csv"');
        
        return $response;
    }

    public function exportLowStock(Request $request)
    {
        $query = Product::with('category')
            ->whereRaw('stock_quantity <= minimum_stock');
            
        // Apply filters
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->has('alert_level')) {
            switch ($request->alert_level) {
                case 'critical':
                    $query->where('stock_quantity', 0);
                    break;
                case 'low':
                    $query->where('stock_quantity', '>', 0)
                          ->whereRaw('stock_quantity <= minimum_stock');
                    break;
            }
        }
        
        $products = $query->orderByRaw('CASE WHEN stock_quantity = 0 THEN 0 ELSE 1 END')
                          ->orderBy('stock_quantity', 'asc')
                          ->get();
        
        $response = new StreamedResponse(function() use ($products) {
            $handle = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($handle, [
                'Product Name',
                'SKU',
                'Category',
                'Current Stock',
                'Minimum Stock',
                'Shortage',
                'Priority Level',
                'Unit Price',
                'Estimated Restock Cost',
                'Last Updated'
            ]);
            
            foreach ($products as $product) {
                $shortage = max(0, $product->minimum_stock - $product->stock_quantity);
                $priority = $product->stock_quantity == 0 ? 'CRITICAL' : 'LOW';
                $restockCost = $product->price ? $shortage * $product->price : 0;
                
                fputcsv($handle, [
                    $product->name,
                    $product->sku,
                    $product->category->name ?? 'N/A',
                    $product->stock_quantity,
                    $product->minimum_stock,
                    $shortage,
                    $priority,
                    $product->price ?? 0,
                    $restockCost,
                    $product->updated_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($handle);
        });
        
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="low-stock-alert-' . date('Y-m-d') . '.csv"');
        
        return $response;
    }

}