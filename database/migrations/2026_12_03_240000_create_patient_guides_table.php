<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sans service, le guide concerne tout l’hôpital.
        Schema::create('patient_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->string('title_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('file')->nullable();
            $table->string('file_ar')->nullable();
            $table->timestamps();
        });

        // Sur un site déjà installé, le lien rejoint la colonne « Préparer ma venue ».
        $neighbour = DB::table('menu_items')->where('location', 'main')->where('url', '/pages/preparer-mon-hospitalisation')->first();

        if ($neighbour !== null && DB::table('menu_items')->where('url', '/guides-patients')->doesntExist()) {
            DB::table('menu_items')->insert([
                'parent_id' => $neighbour->parent_id, 'location' => 'main', 'label' => 'Guides pour les patients', 'label_ar' => 'أدلة المرضى', 'url' => '/guides-patients',
                'sort_order' => (int) DB::table('menu_items')->where('parent_id', $neighbour->parent_id)->max('sort_order') + 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')->where('url', '/guides-patients')->delete();
        Schema::dropIfExists('patient_guides');
    }
};
