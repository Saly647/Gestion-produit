<x-app-layout>
    <div class="container">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Retour</a>

        <h2>Détails du produit</h2>

        <div class="card shadow">
            <div class="card-body">
                <img src="{{ asset('storage/'.$product->image) }}" width="200" class="mb-3 rounded">

                <h3>{{ $product->name }}</h3>
                <p><strong>Prix :</strong> {{ $product->price }} CFA</p>
                <p><strong>Description :</strong><br>{{ $product->details }}</p>
            </div>
        </div>
    </div>
</x-app-layout>

