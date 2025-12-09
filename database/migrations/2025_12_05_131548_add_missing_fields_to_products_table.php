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
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
Schema::table('products', function (Blueprint $table) {
    if (!Schema::hasColumn('products', 'name')) {
        $table->string('name');
    }
    if (!Schema::hasColumn('products', 'price')) {
        $table->decimal('price', 10, 2);
    }
    if (!Schema::hasColumn('products', 'image')) {
        $table->string('image')->nullable();
    }
    // Optionnel
    if (!Schema::hasColumn('products', 'details')) {
        $table->text('details')->nullable();
    }
});

