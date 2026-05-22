<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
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

        return view('dashboard', compact('transactions'));
    }
}