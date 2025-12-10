# Créer le projet Laravel
composer create-project laravel/laravel gestion-produits
# Se déplacer dans le dossier du projet
cd gestion-produits

# Installer Laravel Breeze
composer require laravel/breeze --dev

# Installer l'interface Blade avec Breeze
php artisan breeze:install blade
# Installer les dépendances NPM
npm install 
# Compiler les assets CSS/JS
npm run build

# Copier le fichier d'environnement
cp .env
# Générer la clé de l'application
php artisan key:generate
# Modifier le fichier .env
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Gestion_produits
DB_USERNAME=root
DB_PASSWORD=
# Créer la base de données MySQL
CREATE DATABASE gestion_produits 
# Lancer les migrations (tables utilisateurs par défaut)
php artisan migrate

# Créer la migration pour les produits
php artisan make:migration create_products_table
# Créer le modèle Product
php artisan make:model Product
# Créer le contrôleur Product avec resource
php artisan make:controller ProductController --resource --model=Product
# Créer le lien symbolique pour le stockage
php artisan storage:link

# Exécuter toutes les migrations
php artisan migrate
# Vérifier les migrations
php artisan migrate:status
# Annuler la dernière migration
php artisan migrate:rollback
# Annuler toutes les migrations et réexécuter
php artisan migrate:refresh

# Lancer Tinker pour créer un utilisateur
php artisan tinker

# Dans Tinker, exécuter :
>>> \App\Models\User::create([
>>>     'name' => 'saly',
>>>     'email' => 'mbodjisaly336@gmail.com',
>>>     'password' => bcrypt('password123')
>>> ]);
# Lancer le serveur de développement
php artisan serve
# Développement avec rechargement automatique
npm run dev

# Production (compilation)
npm run build

# Voir toutes les routes
php artisan route:list

# Voir les routes avec middleware auth
php artisan route:list --middleware=auth

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimiser l'application
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan make:seeder ProductSeeder
# Rafraîchir la base avec des données factices
php artisan migrate:refresh --seed
# Initialiser Git
git init

# Configurer Git
git config user.name "saly"
git config user.email "mbodjisaly336@gmail.com"

# Ajouter tous les fichiers
git add .

# Faire un commit
git commit -m "Initial commit - Projet Gestion de Produits"

# Ajouter le dépôt distant
git remote add origin https://github.com/Saly647/Gestion-produit/tree/master

# Pousser vers GitHub
git branch -M main
git push -u origin main








![alt text](docs/capture/Capture1.png) ![alt text](docs/capture/Capture2.png) ![alt text](docs/capture/Capture3.png) ![alt text](docs/capture/Capture4.png) ![alt text](docs/capture/Capture5.png)

<!-- 
git add .
git commit -m "first commit"
git push
 -->
