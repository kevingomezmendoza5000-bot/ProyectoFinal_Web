<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->latest()->paginate(12);

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Request $request, Product $product)
    {
        $product->load('category');

        // Leer los IDs guardados en la cookie
        $recentIds = json_decode(
            $request->cookie('recent_products', '[]'),
            true
        );

        // Si por alguna razón la cookie no contiene un arreglo válido
        if (!is_array($recentIds)) {
            $recentIds = [];
        }

        // Evitar duplicar el producto actual
        $recentIds = array_values(
            array_filter(
                $recentIds,
                fn ($id) => (int) $id !== (int) $product->id
            )
        );

        // Colocar el producto actual de primero
        array_unshift($recentIds, $product->id);

        // Guardar solamente los últimos 5 productos vistos
        $recentIds = array_slice($recentIds, 0, 5);

        // Productos vistos anteriormente, sin incluir el producto actual
        $previousIds = array_slice($recentIds, 1);

        $recentProducts = Product::with('category')
            ->whereIn('id', $previousIds)
            ->get()
            ->sortBy(function ($recentProduct) use ($previousIds) {
                return array_search($recentProduct->id, $previousIds);
            })
            ->values();

        return response()
            ->view(
                'products.show',
                compact('product', 'recentProducts')
            )
            ->cookie(
                'recent_products',
                json_encode($recentIds),
                60 * 24 * 30
            );
    }
}