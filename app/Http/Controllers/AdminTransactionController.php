<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $transactions = DB::table('transactions')
                        ->join('users', 'transactions.user_id', '=', 'users.id')
                        ->select('transactions.*', 'users.name as user_name')
                        ->orderBy('transactions.created_at', 'desc')
                        ->get();

        return view('admin.transactions.index', ['transactions' => $transactions]);
    }

    public function show($id)
    {
        $transaction = DB::table('transactions')
                        ->join('users', 'transactions.user_id', '=', 'users.id')
                        ->select('transactions.*', 'users.name as user_name', 'users.email')
                        ->where('transactions.id', $id)
                        ->first();

        $details = DB::table('transaction_details')
                    ->join('products', 'transaction_details.product_id', '=', 'products.id')
                    ->select('transaction_details.*', 'products.name as product_name', 'products.image')
                    ->where('transaction_details.transaction_id', $id)
                    ->get();

        return view('admin.transactions.show', [
            'transaction' => $transaction,
            'details' => $details
        ]);
    }

    public function print()
    {
        $transactions = DB::table('transactions')
                        ->join('users', 'transactions.user_id', '=', 'users.id')
                        ->select('transactions.*', 'users.name as user_name')
                        ->orderBy('transactions.created_at', 'desc')
                        ->get();

        return view('admin.transactions.print', ['transactions' => $transactions]);
    }
}