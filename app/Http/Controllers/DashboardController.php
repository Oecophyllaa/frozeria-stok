<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items           = $query->latest()->paginate(10)->appends($request->query());
        $categories      = Category::orderBy('name')->get();
        $totalItems      = Item::count();
        $totalCategories = Category::count();
        $lowStockCount   = Item::lowStock()->count();
        $outOfStockCount = Item::outOfStock()->count();

        return view('_dashboard', compact(
            'items',
            'categories',
            'totalItems',
            'totalCategories',
            'lowStockCount',
            'outOfStockCount'
        ));
    }
}
