<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // Show main form page
    public function index()
    {
        return view('product-form');
    }

    // Store new product
    public function store(Request $request)
    {
        // ✅ Validate inputs
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $filePath = storage_path('app/products.json');

        // ✅ Get existing products or start new array
        $products = File::exists($filePath)
            ? json_decode(File::get($filePath), true)
            : [];

        // ✅ Create new product
        $newProduct = [
            'id' => count($products) + 1,
            'name' => $request->product_name,
            'quantity' => (int)$request->quantity,
            'price' => (float)$request->price,
            'datetime' => now()->format('Y-m-d H:i:s'),
            'total_value' => (float)$request->quantity * (float)$request->price,
        ];

        $products[] = $newProduct;

        // ✅ Save to JSON
        File::put($filePath, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'products' => $this->getAllProducts()]);
    }

    // Fetch all products
    public function getProducts()
    {
        return response()->json($this->getAllProducts());
    }

    // Edit a product by ID
    public function edit($id)
    {
        $products = $this->getAllProducts();

        $product = collect($products)->firstWhere('id', $id);

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $filePath = storage_path('app/products.json');
        $products = $this->getAllProducts();

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['name'] = $request->product_name;
                $product['quantity'] = (int)$request->quantity;
                $product['price'] = (float)$request->price;
                $product['total_value'] = $product['quantity'] * $product['price'];
                $product['datetime'] = now()->format('Y-m-d H:i:s');
                break;
            }
        }

        File::put($filePath, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'products' => $this->getAllProducts()]);
    }

    // Delete product by ID
    public function destroy($id)
    {
        $filePath = storage_path('app/products.json');
        $products = $this->getAllProducts();

        $products = array_filter($products, fn($p) => $p['id'] != $id);

        // Reindex IDs
        $products = array_values(array_map(function ($p, $index) {
            $p['id'] = $index + 1;
            return $p;
        }, $products, array_keys($products)));

        File::put($filePath, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'products' => $this->getAllProducts()]);
    }

    // Helper: Fetch all products sorted by latest datetime
    private function getAllProducts()
    {
        $filePath = storage_path('app/products.json');

        if (!File::exists($filePath)) {
            return [];
        }

        $products = json_decode(File::get($filePath), true);

        // Sort latest first
        usort($products, fn($a, $b) => strtotime($b['datetime']) <=> strtotime($a['datetime']));

        return $products;
    }
}
