<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 

class ProductController extends Controller
{
    private $products = [
        ['id' => 1, 'name' => 'Laptop', 'price' => 12000000, 'stock' => 16, 'category' => 'electronic'],
        ['id' => 2, 'name' => 'Mouse', 'price' => 150000, 'stock' => 40, 'category' => 'electronic'],
        ['id' => 3, 'name' => 'Keyboard', 'price' => 350000, 'stock' => 15, 'category' => 'electronic'],
    ];

    public function show(string $id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }
        return response()->json(['message' => 'Product not found'], 404);
    }

    public function search(Request $request)
    {
        $keyword = strtolower($request->name);
        $result = array_filter($this->products, function ($p) use ($keyword) {
            return str_contains(strtolower($p['name']), $keyword);
        });
        return response()->json(array_values($result));
    }

    public function filterStock(Request $request)
    {
        $minStock = $request->stock;
        $result = array_filter($this->products, function ($p) use ($minStock) {
            return $p['stock'] > $minStock;
        });
        return response()->json(array_values($result));
    }

    public function getByCategory(Request $request, $category)
    {
        $minPrice = $request->min_price ?? 0;
        $result = array_filter($this->products, function ($p) use ($category, $minPrice) {
            return strtolower($p['category']) == strtolower($category) && $p['price'] >= $minPrice;
        });
        return response()->json(array_values($result));
    }

    public function maxPrice()
    {
        $max = collect($this->products)->sortByDesc('price')->first();
        return response()->json($max);
    }

    public function minStock()
    {
        $min = collect($this->products)->sortBy('stock')->first();
        return response()->json($min);
    }
}




// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;

// class ProductController extends Controller
// {
//     public function index()
//     {
//         $products = [
//             [
//                 'id' => 1,
//                 'name' => 'Laptop',
//                 'stock' => 20,
//                 'price' => 12000000
//             ],
//             [
//                 'id' => 2,
//                 'name' => 'Keyboard',
//                 'stock' => 15,
//                 'price' => 350000
//             ]
//         ];
//         return response()->json($products);
//     }
// }
