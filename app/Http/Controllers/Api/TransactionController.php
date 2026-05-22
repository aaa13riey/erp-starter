<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = [
            [
                "invoice" => "INV001",
                "customer" => "Andi",
                "total" => 500000
            ]
        ];

        return response()->json($transactions);
    }
}