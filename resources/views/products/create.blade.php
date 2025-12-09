<x-app-layout>
    <div class="container">
        <h2>Créer un Produit</h2>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label>Prix</label>
                <input type="number" class="form-control" name="price" required>
            </div>

            <div class="mb-3">
                <label>Détails</label>
                <textarea class="form-control" name="details"></textarea>
            </div>

            <div class="mb-3">
                <label>Image (jpg,png – max 2Mo)</label>
                <input type="file" class="form-control" name="image" required>
            </div>

            <button class="btn btn-success">Créer</button>
        </form>
    </div>
</x-app-layout>
