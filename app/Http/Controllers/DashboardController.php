<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalItems      = Item::count();
        $totalCategories = Category::count();
        $lowStockCount   = Item::lowStock()->count();
        $outOfStockCount = Item::outOfStock()->count();

        return view('_dashboard', compact(
            'totalItems',
            'totalCategories',
            'lowStockCount',
            'outOfStockCount'
        ));
    }
}
