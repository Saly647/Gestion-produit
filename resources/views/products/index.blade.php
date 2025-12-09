@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Liste des Produits</h1>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Ajouter un produit</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }} CFA</td>
                <td><img src="{{ asset('storage/'.$product->image) }}" width="80"></td>
                <td style="display: flex; justify-content:center ">
                    <a class="btn btn-info" href="{{ route('products.show', $product->id) }}">Voir</a>
                    <a class="btn btn-warning" href="{{ route('products.edit', $product->id) }}">Modifier</a>

                    <form action="{{ route('products.destroy', $product->id) }}" 
                          method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Supprimer ?')">
                            Supprimer
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
