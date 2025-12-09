<x-app-layout>
    <div class="container-fluid px-4 py-4">
        <!-- Header avec filtres et actions -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 mb-1">AutoMarket Pro</h1>
                {{-- <p class="text-muted mb-0">{{ $products->count() }} produits disponibles</p> --}}
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('products.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="fas fa-plus-circle"></i>
                    <span>Publier un produit</span>
                </a>
            </div>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Rechercher des produits, fournisseurs, catégories...">
                            <button class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Rechercher
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select">
                            <option selected>Trier par : Pertinence</option>
                            <option value="newest">Plus récent</option>
                            <option value="price_low">Prix croissant</option>
                            <option value="price_high">Prix décroissant</option>
                            <option value="popular">Plus populaire</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        @if($products->count() > 0)
            <!-- Barre d'actions groupées -->
            <div class="card shadow-sm mb-4">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <!-- Bouton d'export -->
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-download me-2"></i>Exporter
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2"></i>CSV</a></li>
                                </ul>
                            </div>
                            
                            <!-- Filtres rapides -->
                            <div class="btn-group" role="group">
                                <input type="radio" class="btn-check" name="filter" id="filter-all" autocomplete="off" checked>
                                <label class="btn btn-outline-secondary" for="filter-all">
                                    Tous ({{ $products->count() }})
                                </label>
                                
                                <input type="radio" class="btn-check" name="filter" id="filter-stock" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="filter-stock">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Stock bas
                                </label>
                                
                                <input type="radio" class="btn-check" name="filter" id="filter-active" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="filter-active">
                                    <i class="fas fa-check-circle me-1"></i> Actifs
                                </label>
                            </div>
                        </div>
                        
                        <!-- Bouton d'action groupée -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cogs me-2"></i>Actions groupées
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-check-circle me-2"></i>Activer la sélection</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-ban me-2"></i>Désactiver la sélection</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Supprimer la sélection</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Affichage en grille -->
            <div class="row g-4 mb-4">
                @foreach($products as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card product-card h-100 shadow-sm border-hover">
                            <!-- Checkbox pour sélection multiple -->
                            <div class="product-select position-absolute top-2 start-2 z-1">
                                <div class="form-check">
                                    <input class="form-check-input product-checkbox" type="checkbox" 
                                           value="{{ $product->id }}" id="product-{{ $product->id }}">
                                    <label class="form-check-label visually-hidden" for="product-{{ $product->id }}"></label>
                                </div>
                            </div>
                            
                            <!-- Badge d'état -->
                            <div class="position-absolute top-2 start-2 ms-4">
                                @if($product->stock <= 5)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-circle me-1"></i>Stock bas
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Image du produit -->
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                <img src="{{ asset('storage/'.$product->image) }}" 
                                     class="card-img-top h-100 object-fit-cover" 
                                     alt="{{ $product->name }}">
                                <!-- Actions rapides sur hover -->
                                <div class="product-actions position-absolute top-2 end-2 d-flex flex-column gap-1">
                                    <!-- Bouton favoris -->
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm action-btn" 
                                            data-bs-toggle="tooltip" 
                                            title="Ajouter aux favoris">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    
                                    <!-- Bouton comparer -->
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm action-btn" 
                                            data-bs-toggle="tooltip" 
                                            title="Comparer">
                                        <i class="fas fa-balance-scale"></i>
                                    </button>
                                    
                                    <!-- Bouton partager -->
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm action-btn" 
                                            data-bs-toggle="tooltip" 
                                            title="Partager"
                                            onclick="shareProduct('{{ $product->id }}')">
                                        <i class="fas fa-share-alt"></i>
                                    </button>
                                </div>
                                
                                <!-- Badge promotionnel -->
                                @if($product->discount)
                                    <div class="position-absolute bottom-0 start-0 bg-success text-white px-2 py-1">
                                        <i class="fas fa-tag me-1"></i>-{{ $product->discount }}%
                                    </div>
                                @endif
                            </div>

                            <!-- Détails du produit -->
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <small class="text-muted">Fournisseur #{{ $product->id }}</small>
                                    <!-- Statut du produit -->
                                    <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                        {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                                
                                <h5 class="card-title text-truncate mb-2" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>
                                
                                <!-- Note/Étoiles -->
                                <div class="d-flex align-items-center mb-2">
                                    <div class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($product->rating ?? 3.5))
                                                <i class="fas fa-star"></i>
                                            @elseif($i == ceil($product->rating ?? 3.5) && ($product->rating ?? 3.5) - floor($product->rating ?? 3.5) > 0)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <small class="text-muted ms-2">({{ $product->reviews_count ?? rand(10, 200) }})</small>
                                </div>

                                <!-- Prix -->
                                <div class="mt-auto">
                                    @if($product->discount)
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h4 class="text-primary mb-0">
                                                {{ number_format($product->price * (100 - $product->discount) / 100, 0, ',', ' ') }} CFA
                                            </h4>
                                            <small class="text-danger text-decoration-line-through">
                                                {{ number_format($product->price, 0, ',', ' ') }} CFA
                                            </small>
                                        </div>
                                    @else
                                        <h4 class="text-primary mb-1">
                                            {{ number_format($product->price, 0, ',', ' ') }} CFA
                                        </h4>
                                    @endif
                                    
                                    <small class="text-success d-block mb-2">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Commande min. {{ $product->min_order ?? rand(1, 10) }}
                                    </small>
                                    
                                    <!-- Actions principales -->
                                    <div class="d-grid gap-2 mt-3">
                                        <!-- Bouton Voir détails avec menu déroulant -->
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('products.show', $product->id) }}" 
                                               class="btn btn-primary btn-sm d-flex align-items-center justify-content-center gap-2">
                                                <i class="fas fa-eye"></i>
                                                <span>Voir</span>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                <span class="visually-hidden">Plus d'options</span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('products.show', $product->id) }}">
                                                        <i class="fas fa-info-circle me-2"></i>Détails complets
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fas fa-chart-line me-2"></i>Statistiques
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fas fa-copy me-2"></i>Dupliquer
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        
                                        <!-- Boutons Édition et Suppression -->
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('products.edit', $product->id) }}" 
                                               class="btn btn-warning btn-sm flex-fill d-flex align-items-center justify-content-center gap-2"
                                               data-bs-toggle="tooltip"
                                               title="Modifier le produit">
                                                <i class="fas fa-edit"></i>
                                                <span class="d-none d-md-inline">Modifier</span>
                                            </a>
                                            
                                            <!-- Bouton de suppression avec confirmation -->
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm flex-fill d-flex align-items-center justify-content-center gap-2"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $product->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="Supprimer le produit">
                                                <i class="fas fa-trash"></i>
                                                <span class="d-none d-md-inline">Supprimer</span>
                                            </button>
                                            
                                            <!-- Modal de confirmation de suppression -->
                                            <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-danger">
                                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                                Confirmer la suppression
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Êtes-vous sûr de vouloir supprimer le produit <strong>"{{ $product->name }}"</strong> ?</p>
                                                            <p class="text-muted small">Cette action est irréversible et supprimera toutes les données associées.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i>Annuler
                                                            </button>
                                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-trash me-1"></i>Supprimer définitivement
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Bouton d'action rapide pour le stock -->
                                        @if($product->stock <= 10)
                                            <button class="btn btn-outline-info btn-sm d-flex align-items-center justify-content-center gap-2"
                                                    onclick="reorderStock('{{ $product->id }}')"
                                                    data-bs-toggle="tooltip"
                                                    title="Réapprovisionner le stock">
                                                <i class="fas fa-truck-loading"></i>
                                                <span>Commander stock</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="card-footer bg-transparent border-top">
                                <div class="d-flex justify-content-between align-items-center small text-muted">
                                    <span>
                                        <i class="fas fa-shipping-fast me-1"></i>
                                        {{ $product->delivery_time ?? rand(1, 5) }} jours
                                    </span>
                                    <span>
                                        <i class="fas fa-box me-1"></i>
                                        {{ $product->stock ?? 0 }} unités
                                    </span>
                                    <span>
                                        <i class="fas fa-eye me-1"></i>
                                        {{ $product->views ?? rand(50, 1000) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <!-- État vide -->
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-box-open fa-4x text-muted"></i>
                </div>
                <h3 class="h4 mb-3">Aucun produit disponible</h3>
                <p class="text-muted mb-4">Commencez par ajouter votre premier produit à la marketplace</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle me-2"></i>Créer votre premier produit
                </a>
            </div>
        @endif
    </div>

    @push('styles')
    <style>
        .product-card {
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
            border-color: #0d6efd;
        }
        
        .action-btn {
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.3s ease;
        }
        
        .product-card:hover .action-btn {
            opacity: 1;
            transform: translateX(0);
        }
        
        .product-select {
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .product-card:hover .product-select {
            opacity: 1;
        }
        
        .btn-group .dropdown-toggle-split {
            border-left-color: rgba(255,255,255,0.2);
        }
        
        /* Animation pour les boutons */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .btn-primary:hover {
            animation: pulse 0.3s ease;
        }
        
        /* Bouton danger avec effet */
        .btn-danger {
            position: relative;
            overflow: hidden;
        }
        
        .btn-danger:hover {
            background-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.2);
        }
        
        /* Bouton warning */
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            border: none;
            color: #212529;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #e0a800, #d39e00);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.2);
        }
        
        /* Bouton outline */
        .btn-outline-info:hover {
            background-color: #0dcaf0;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .action-btn {
                opacity: 1;
                transform: translateX(0);
            }
            
            .product-select {
                opacity: 1;
            }
            
            .btn-group .dropdown-toggle-split {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }
        
        /* Badge animations */
        .badge {
            transition: all 0.3s;
        }
        
        .badge:hover {
            transform: scale(1.05);
        }
        
        /* Tooltip custom */
        .tooltip-inner {
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        // Initialiser les tooltips Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    trigger: 'hover'
                });
            });
        });

        // Fonction de partage
        function shareProduct(productId) {
            const productUrl = window.location.origin + '/products/' + productId;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Découvrez ce produit',
                    text: 'Regardez ce produit intéressant sur notre marketplace',
                    url: productUrl,
                })
                .then(() => console.log('Partage réussi'))
                .catch((error) => console.log('Erreur de partage:', error));
            } else {
                // Fallback pour les navigateurs sans support
                navigator.clipboard.writeText(productUrl).then(() => {
                    alert('Lien copié dans le presse-papier !');
                });
            }
        }

        // Réapprovisionnement de stock
        function reorderStock(productId) {
            if (confirm('Voulez-vous commander du stock pour ce produit ?')) {
                // Simulation d'appel API
                fetch(`/products/${productId}/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    alert('Commande de stock envoyée avec succès !');
                    location.reload();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la commande de stock');
                });
            }
        }

        // Gestion des sélections multiples
        document.querySelectorAll('.product-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });

        function updateSelectedCount() {
            const selectedCount = document.querySelectorAll('.product-checkbox:checked').length;
            const allCheckbox = document.querySelector('#select-all');
            
            if (allCheckbox) {
                allCheckbox.checked = selectedCount === document.querySelectorAll('.product-checkbox').length;
                allCheckbox.indeterminate = selectedCount > 0 && selectedCount < document.querySelectorAll('.product-checkbox').length;
            }
        }

        // Sélection/désélection de tous les produits
        document.querySelector('#select-all')?.addEventListener('change', function(e) {
            document.querySelectorAll('.product-checkbox').forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            updateSelectedCount();
        });

        // Actions groupées
        function performBulkAction(action) {
            const selectedIds = Array.from(document.querySelectorAll('.product-checkbox:checked'))
                .map(cb => cb.value);
            
            if (selectedIds.length === 0) {
                alert('Veuillez sélectionner au moins un produit');
                return;
            }

            if (confirm(`Êtes-vous sûr de vouloir ${action} ${selectedIds.length} produit(s) ?`)) {
                // Envoyer la requête AJAX
                fetch('/products/bulk-action', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        action: action,
                        ids: selectedIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de l\'exécution de l\'action');
                });
            }
        }
    </script>
    @endpush
</x-app-layout>