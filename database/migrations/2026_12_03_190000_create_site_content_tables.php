<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Réglages saisis dans l’administration ; sans ligne, la valeur de config/hopital.php s’applique.
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
        });

        // Menu principal (rubrique > colonne > lien) et liens de la barre du haut
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('location')->index();
            $table->string('label');
            $table->string('label_ar')->nullable();
            $table->string('url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('home_cards', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->string('credit_title')->nullable();
            $table->string('credit_author')->nullable();
            $table->string('credit_licence')->nullable();
            $table->string('credit_licence_url')->nullable();
            $table->string('credit_source', 500)->nullable();
        });

        Schema::table('quick_links', function (Blueprint $table) {
            $table->string('label_ar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quick_links', function (Blueprint $table) {
            $table->dropColumn('label_ar');
        });

        Schema::table('home_cards', function (Blueprint $table) {
            $table->dropColumn(['title_ar', 'credit_title', 'credit_author', 'credit_licence', 'credit_licence_url', 'credit_source']);
        });

        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('settings');
    }
};
