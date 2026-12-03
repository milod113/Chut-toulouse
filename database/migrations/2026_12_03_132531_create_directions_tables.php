<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('directions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('missions')->nullable();
            $table->text('missions_ar')->nullable();
            $table->string('location')->nullable();
            $table->string('location_ar')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('reception_hours')->nullable();
            $table->string('reception_hours_ar')->nullable();
            $table->unsignedBigInteger('director_id')->nullable();
            $table->timestamps();
        });

        Schema::create('direction_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('head_id')->nullable();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('direction_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('direction_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('role')->nullable();
            $table->string('role_ar')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_visible')->default(false);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('title_ar')->nullable();
            $table->string('type');
            $table->unsignedSmallInteger('year');
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });

        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained()->cascadeOnDelete();
            $table->string('album');
            $table->string('album_ar')->nullable();
            $table->date('taken_on')->nullable();
            $table->string('caption')->nullable();
            $table->string('caption_ar')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->foreignId('direction_id')->nullable()->constrained()->nullOnDelete();
            $table->string('photo')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('direction_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('change_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('service_id')->nullable()->change();
            $table->foreignId('direction_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('change_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('direction_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('direction_id');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('direction_id');
            $table->dropColumn('photo');
        });

        Schema::dropIfExists('photos');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('direction_members');
        Schema::dropIfExists('direction_units');
        Schema::dropIfExists('directions');
    }
};
