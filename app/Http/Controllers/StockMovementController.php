<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'user']);
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Filter by product
        if ($request->has('product') && $request->product) {
            $query->where('product_id', $request->product);
        }
        
        // Search by product name or notes
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('product', function($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('sku', 'like', "%{$search}%");
                })->orWhere('notes', 'like', "%{$search}%");
            });
        }
        
        $movements = $query->orderBy('created_at', 'desc')->paginate(15);
        $products = Product::select('id', 'name', 'sku')->orderBy('name')->get();
        
        // Summary stats
        $totalIn = StockMovement::where('type', 'in')
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->sum('quantity');
            
        $totalOut = StockMovement::where('type', 'out')
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->sum('quantity');
        
        return view('stock-movements.index', compact('movements', 'products', 'totalIn', 'totalOut'));
    }

    public function create()
    {
        $products = Product::select('id', 'name', 'sku', 'stock_quantity', 'unit')
            ->orderBy('name')
            ->get();
            
        return view('stock-movements.create', compact('products'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if we have enough stock for 'out' movement
        if ($request->type === 'out' && $request->quantity > $product->stock_quantity) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Cannot remove more stock than available. Current stock: ' . $product->stock_quantity]);
        }

        DB::transaction(function () use ($request, $product) {
            $stockBefore = $product->stock_quantity;
            
            // Calculate stock after movement
            if ($request->type === 'in') {
                $stockAfter = $stockBefore + $request->quantity;
            } else {
                $stockAfter = $stockBefore - $request->quantity;
            }

            // Create stock movement record
            StockMovement::create([
                'product_id' => $request->product_id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'quantity' => $request->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'notes' => $request->notes,
            ]);

            // Update product stock
            $product->update(['stock_quantity' => $stockAfter]);
        });

        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement recorded successfully! Product stock updated.');
    }

    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load(['product', 'user']);
        
        // Get related movements for this product
        $relatedMovements = StockMovement::with(['product', 'user'])
            ->where('product_id', $stockMovement->product_id)
            ->where('id', '!=', $stockMovement->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('stock-movements.show', compact('stockMovement', 'relatedMovements'));
    }

    public function edit(StockMovement $stockMovement)
    {
        // Generally, stock movements shouldn't be edited for audit trail
        // But we can allow editing notes within a time limit
        
        if ($stockMovement->created_at->diffInHours(now()) > 24) {
            return back()->withErrors(['error' => 'Stock movements older than 24 hours cannot be edited for audit trail integrity.']);
        }
        
        $products = Product::select('id', 'name', 'sku', 'stock_quantity', 'unit')
            ->orderBy('name')
            ->get();
            
        return view('stock-movements.edit', compact('stockMovement', 'products'));
    }

    public function update(Request $request, StockMovement $stockMovement)
    {
        if ($stockMovement->created_at->diffInHours(now()) > 24) {
            return back()->withErrors(['error' => 'Stock movements older than 24 hours cannot be edited for audit trail integrity.']);
        }
        
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        // Only allow updating notes, not quantities or products for audit trail
        $stockMovement->update([
            'notes' => $request->notes,
        ]);

        return redirect()->route('stock-movements.show', $stockMovement)
            ->with('success', 'Stock movement notes updated successfully!');
    }

    public function destroy(StockMovement $stockMovement)
    {
        // Generally, stock movements shouldn't be deleted for audit trail
        // Only allow deletion within a very short time frame and by admin
        
        if ($stockMovement->created_at->diffInMinutes(now()) > 30) {
            return back()->withErrors(['error' => 'Stock movements older than 30 minutes cannot be deleted for audit trail integrity.']);
        }

        DB::transaction(function () use ($stockMovement) {
            $product = $stockMovement->product;
            
            // Reverse the stock change
            if ($stockMovement->type === 'in') {
                $product->decrement('stock_quantity', $stockMovement->quantity);
            } else {
                $product->increment('stock_quantity', $stockMovement->quantity);
            }
            
            $stockMovement->delete();
        });

        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement deleted and stock reverted successfully!');
    }
}