<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;

class TransactionController extends Controller
{
    private $transactions = [
        ['invoice' => 'INV001', 'customer' => 'Andi', 'total' => 500000],
        ['invoice' => 'INV002', 'customer' => 'Budi', 'total' => 1500000],
        ['invoice' => 'INV003', 'customer' => 'Andi', 'total' => 250000],
    ];

    private $reports = [
        ['id' => 1, 'year' => '2025', 'month' => '10', 'revenue' => 15000000, 'profit' => 5000000],
        ['id' => 2, 'year' => '2025', 'month' => '11', 'revenue' => 12000000, 'profit' => 3000000],
        ['id' => 3, 'year' => '2026', 'month' => '01', 'revenue' => 20000000, 'profit' => 8000000],
        ['id' => 4, 'year' => '2025', 'month' => '10', 'revenue' => 5000000,  'profit' => 1500000],
    ];


    public function summary()
    {
        $totalTransaksi = count($this->transactions);
        $totalNominal = array_sum(array_column($this->transactions, 'total'));
        $rataRata = $totalTransaksi > 0 ? $totalNominal / $totalTransaksi : 0;

        return response()->json([
            'total_transaksi' => $totalTransaksi,
            'total_nominal' => $totalNominal,
            'rata_rata' => $rataRata
        ]);
    }

    public function getByCustomer($name)
    {
        $result = array_filter($this->transactions, function ($t) use ($name) {
            return strtolower($t['customer']) == strtolower($name);
        });
        return response()->json(array_values($result));
    }

    public function report($year, $month)
    {
        $result = array_filter($this->reports, function ($r) use ($year, $month) {
            return $r['year'] == $year && $r['month'] == $month;
        });

        if (count($result) > 0) {
            return response()->json(array_values($result));
        } else {
            return response()->json([
                'message' => "Report untuk Tahun $year dan Bulan $month tidak ditemukan."
            ], 404);
        }
    }
}

// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;

// class TransactionController extends Controller
// {
//     public function index()
//     {
//         $transactions = [
//             [
//                 'invoice' => 'INV001',
//                 'customer' => 'Andi',
//                 'total' => 500000
//             ]
//         ];

//         return response()->json($transactions);
//     }
// }