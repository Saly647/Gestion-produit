<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::all(); // Récupère tous les produits
        return view('dashboard', compact('products'));
    }
}
