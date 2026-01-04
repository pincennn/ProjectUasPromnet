<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function process()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login dulu untuk checkout!']);
        }

        $cart = session()->get('cart');
        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong!');
        }

        DB::transaction(function () use ($cart) {
            
            $totalPrice = 0;
            foreach ($cart as $id => $details) {
                $totalPrice += $details['price'] * $details['quantity'];
            }

            $transactionId = DB::table('transactions')->insertGetId([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'status' => 'paid',
                'transaction_date' => now(), 
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cart as $id => $details) {

                DB::table('transaction_details')->insert([
                    'transaction_id' => $transactionId,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('products')->where('id', $id)->decrement('stock', $details['quantity']);
            }

            session()->forget('cart');
        });

        return redirect()->route('transactions.history')->with('success', 'Transaksi Berhasil! Stok sudah dikurangi.');
    }

    public function history()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $transactions = DB::table('transactions')
                        ->where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('history', ['transactions' => $transactions]);
    }
}