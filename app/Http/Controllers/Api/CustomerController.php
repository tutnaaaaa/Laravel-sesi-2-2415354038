<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private $customers = [
        ['id' => 1, 'name' => 'Andi', 'city' => 'Denpasar'],
        ['id' => 2, 'name' => 'Budi', 'city' => 'Jakarta'],
        ['id' => 3, 'name' => 'Sinta', 'city' => 'Denpasar'],
    ];

    public function getByCity($city)
    {
        $result = array_filter($this->customers, function ($c) use ($city) {
            return strtolower($c['city']) == strtolower($city);
        });
        return response()->json(array_values($result));
    }

    public function search(Request $request)
    {
        $city = strtolower($request->city);
        $result = array_filter($this->customers, function ($c) use ($city) {
            return strtolower($c['city']) == $city;
        });
        return response()->json(array_values($result));
    }
}








// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;

// class CustomerController extends Controller
// {
//     public function index()
//     {
//         $customers = [
//             [
//                 'id' => 1,
//                 'name' => 'Andi',
//                 'city' => 'Denpasar'
//             ],
//             [
//                 'id' => 2,
//                 'name' => 'Sinta',
//                 'city' => 'Bandung'
//             ]
//         ];
//         return response()->json($customers);
//     }
// }
