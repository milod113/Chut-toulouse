<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('core_values', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->text('behaviours');
            $table->text('behaviours_ar')->nullable();
            $table->string('icon')->default('heart');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        // Sur un site déjà installé, le lien se place sous « Qui sommes-nous ? » dans le menu.
        $about = DB::table('menu_items')->where('location', 'main')->where('url', '/a-propos')->first();

        if ($about !== null && DB::table('menu_items')->where('url', '/nos-valeurs')->doesntExist()) {
            DB::table('menu_items')->where('parent_id', $about->parent_id)->where('sort_order', '>', $about->sort_order)->increment('sort_order');
            DB::table('menu_items')->insert([
                'parent_id' => $about->parent_id, 'location' => 'main', 'label' => 'Nos valeurs', 'label_ar' => 'قيمنا', 'url' => '/nos-valeurs',
                'sort_order' => $about->sort_order + 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')->where('url', '/nos-valeurs')->delete();
        Schema::dropIfExists('core_values');
    }
};
