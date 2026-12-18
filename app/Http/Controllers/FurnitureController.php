<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Furniture;
use Illuminate\Http\Request;

class FurnitureController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->pluck('name', 'slug');

        $requested = $request->query('category', 'all');

        $active = $requested === 'all' || $categories->has($requested)
            ? $requested
            : 'all';

        $items = Furniture::with('category')
            ->when($active !== 'all', function ($query) use ($active) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $active));
            })
            ->orderBy('name')
            ->get();

        return view('furniture.index', [
            'items' => $items,
            'categories' => $categories,
            'active' => $active,
        ]);
    }
}