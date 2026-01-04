<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $income = DB::table('transactions')->sum('total_price');

        $salesCount = DB::table('transactions')->count();

        $productCount = DB::table('products')->count();

        $userCount = DB::table('users')->where('role', 'user')->count();

        return view('admin.dashboard', [
            'income' => $income,
            'salesCount' => $salesCount,
            'productCount' => $productCount,
            'userCount' => $userCount
        ]);
    }
}