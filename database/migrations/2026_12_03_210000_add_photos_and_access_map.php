<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Une photo de galerie appartient à une direction, un service ou un établissement.
        Schema::table('photos', function (Blueprint $table) {
            $table->unsignedBigInteger('direction_id')->nullable()->change();
            $table->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('establishment_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('banner')->nullable();
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->string('banner')->nullable();
        });

        // Points numérotés posés sur le plan du site (en % de la largeur et de la hauteur de l'image)
        Schema::create('map_points', function (Blueprint $table) {
            $table->id();
            $table->string('kind');
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('description')->nullable();
            $table->string('description_ar')->nullable();
            $table->decimal('x', 5, 2)->nullable();
            $table->decimal('y', 5, 2)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // « Plans et accès » menait à la liste des établissements : il mène maintenant au plan.
        DB::table('quick_links')->where('url', '/etablissements')->where('label', 'Plans et accès')->update(['url' => '/plan-d-acces']);

        $column = DB::table('menu_items')->where('location', 'main')->where('label', 'Trouver')->whereNotNull('parent_id')->first();

        if ($column !== null && DB::table('menu_items')->where('url', '/plan-d-acces')->doesntExist()) {
            DB::table('menu_items')->insert([
                'parent_id' => $column->id, 'location' => 'main', 'label' => 'Plan d’accès', 'label_ar' => 'مخطط الوصول', 'url' => '/plan-d-acces',
                'sort_order' => (int) DB::table('menu_items')->where('parent_id', $column->id)->max('sort_order') + 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')->where('url', '/plan-d-acces')->delete();
        DB::table('quick_links')->where('url', '/plan-d-acces')->update(['url' => '/etablissements']);

        Schema::dropIfExists('map_points');

        Schema::table('establishments', function (Blueprint $table) {
            $table->dropColumn('banner');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('banner');
        });

        Schema::table('photos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('establishment_id');
            $table->dropConstrainedForeignId('service_id');
        });
    }
};
