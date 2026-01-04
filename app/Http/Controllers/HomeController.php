<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class HomeController extends Controller
{
   public function index(Request $request)
    {
        $keyword = $request->input('search');

        $query = DB::table('products')->orderBy('created_at', 'desc');

        if ($keyword) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        $products = $query->paginate(8)->withQueryString();

        return view('homepage', ['products' => $products]);
    }

    public function show($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        return view('product_detail', ['product' => $product]);
    }
}