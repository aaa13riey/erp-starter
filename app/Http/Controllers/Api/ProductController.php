<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $id)
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'price' => 12000000,
                'stock' => 10
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'price' => 150000,
                'stock' => 40
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'price' => 350000,
                'stock' => 15
            ]
        ];

        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }

        return response()->json([
            'message' => 'Product tidak ditemukan'
        ]);
    }

    public function search(Request $request)
    {
        $name = $request->name;

        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'price' => 12000000,
                'stock' => 10
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'price' => 150000,
                'stock' => 40
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'price' => 350000,
                'stock' => 15
            ]
        ];

        foreach ($products as $product) {
            if (strtolower($product['name']) == strtolower($name)) {
                return response()->json($product);
            }
        }

        return response()->json([
            'message' => 'Product tidak ditemukan'
        ]);
    }

    public function filterStock(Request $request)
    {
        $stock = $request->stock;

        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'price' => 12000000,
                'stock' => 10
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'price' => 150000,
                'stock' => 40
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'price' => 350000,
                'stock' => 15
            ]
        ];

        $result = [];

        foreach ($products as $product) {
            if ($product['stock'] > $stock) {
                $result[] = $product;
            }
        }

        return response()->json($result);
    }

    public function maxPrice()
{
    $products = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'price' => 12000000,
            'stock' => 10
        ],
        [
            'id' => 2,
            'name' => 'Mouse',
            'price' => 150000,
            'stock' => 40
        ],
        [
            'id' => 3,
            'name' => 'Keyboard',
            'price' => 350000,
            'stock' => 15
        ]
    ];

    $maxProduct = $products[0];

    foreach ($products as $product) {
        if ($product['price'] > $maxProduct['price']) {
            $maxProduct = $product;
        }
    }

    return response()->json($maxProduct);
}

public function minStock()
{
    $products = [
        [
            'id' => 1,
            'name' => 'Switch',
            'price' => 12000000,
            'stock' => 10
        ],
        [
            'id' => 2,
            'name' => 'Ipad',
            'price' => 150000,
            'stock' => 40
        ],
        [
            'id' => 3,
            'name' => 'Headphone',
            'price' => 350000,
            'stock' => 15
        ]
    ];

    $minProduct = $products[0];

    foreach ($products as $product) {
        if ($product['stock'] < $minProduct['stock']) {
            $minProduct = $product;
        }
    }

    return response()->json($minProduct);
}


}