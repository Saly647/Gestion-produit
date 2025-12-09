<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
       

            $table->id();                       // id auto-increment
            $table->string('name');             // nom du produit
            $table->decimal('price', 10, 2);    // prix
            $table->text('details')->nullable(); // détails (nullable)
            $table->string('image');            // image
            $table->timestamps();               // created_at et updated_at
        });
    }

   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
