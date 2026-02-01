<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()->orderBy('name')->get();

        $query = Product::query()
            ->with(['category', 'images', 'variants'])
            ->withMin('variants', 'price');

        if ($categorySlug = $request->string('category')->toString()) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($search = $request->string('search')->toString()) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $sort = $request->string('sort')->toString();
        if ($sort === 'price_asc') {
            $query->orderBy('variants_min_price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('variants_min_price', 'desc');
        } elseif ($sort === 'newest') {
            $query->latest();
        } else {
            // Default ("Popularity" placeholder): newest for now.
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = $categories->firstWhere('slug', $request->category);
        }

        return view('menu.index', compact('categories', 'products', 'activeCategory'));
    }
}
