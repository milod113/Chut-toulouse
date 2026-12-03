<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('name_ar')->nullable();
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('pole_id')->nullable()->constrained()->nullOnDelete();
        });

        // Les pôles saisis jusqu'ici comme simple texte deviennent des pôles à part entière.
        $names = DB::table('services')->whereNotNull('category')->where('category', '!=', '')->orderBy('category')->distinct()->pluck('category');

        foreach ($names as $position => $name) {
            $id = DB::table('poles')->insertGetId([
                'name' => $name,
                'name_ar' => DB::table('services')->where('category', $name)->whereNotNull('category_ar')->value('category_ar'),
                'slug' => Str::slug($name) ?: 'pole-'.($position + 1),
                'sort_order' => $position + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('services')->where('category', $name)->update(['pole_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pole_id');
        });

        Schema::dropIfExists('poles');
    }
};
