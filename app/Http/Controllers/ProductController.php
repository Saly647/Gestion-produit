<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Applique le middleware 'auth'
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste des produits
    public function index()
    {
        $products = Product::all();
        return view('dashboard', compact('products'));
        
    }

    // Formulaire de création
    public function create()
    {
        return view('products.create');
    }

    // Enregistrement d’un nouveau produit
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'details' => $request->details,
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produit ajouté !');
    }

    // Afficher un produit
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Formulaire d’édition
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Mise à jour d’un produit
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png|max:2048',
        ]);

        // Si une nouvelle image est envoyée, on remplace l’ancienne
        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si elle existe
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'details' => $request->details,
            'image' => $product->image,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produit mis à jour !');
    }

    // Suppression d’un produit
    public function destroy(Product $product)
    {
        // Supprimer l’image si elle existe
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Produit supprimé !');
    }
}

