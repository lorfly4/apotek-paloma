<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('inventory.view');

        $products = Product::query()
            ->with('category')
            ->where('stock_type', 'limited')
            ->when($request->search, fn ($query, $search) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $lowStockProducts = Product::query()
            ->where('stock_type', 'limited')
            ->where('is_active', true)
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(10)
            ->get();

        return view('admin.inventory.index', compact('products', 'lowStockProducts'));
    }

    public function movements(Request $request): View
    {
        Gate::authorize('inventory.view');

        $movements = ProductStockMovement::query()
            ->with(['product', 'actor'])
            ->when($request->product, fn ($query, $search) => $query->whereHas('product', fn ($product) => $product
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->date, fn ($q, $date) => $q->whereDate('created_at', $date))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.inventory.movements', compact('movements'));
    }
}
