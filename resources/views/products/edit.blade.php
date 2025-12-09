<x-app-layout>
    <div class="container">
        <h2>Modifier le Produit</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
            </div>

            <div class="mb-3">
                <label>Prix</label>
                <input type="number" class="form-control" name="price" value="{{ $product->price }}" required>
            </div>

            <div class="mb-3">
                <label>Détails</label>
                <textarea class="form-control" name="details">{{ $product->details }}</textarea>
            </div>

            <div class="mb-3">
                <label>Nouvelle image (facultatif)</label>
                <input type="file" class="form-control" name="image">

                <p class="mt-2">Image actuelle :</p>
                <img src="{{ asset('storage/'.$product->image) }}" width="120">
            </div>

            <button class="btn btn-primary">Mettre à jour</button>
        </form>
    </div>
</x-app-layout>
