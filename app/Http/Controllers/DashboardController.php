<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $transactions = app(\App\Http\Controllers\Api\TransactionController::class)->index()->getData(true);
        $products = app(\App\Http\Controllers\Api\ProductController::class)->index()->getData(true);
        $customers = app(\App\Http\Controllers\Api\CustomerController::class)->index()->getData(true);

        return view('dashboard', compact('products', 'transactions', 'customers'));
    }
}
