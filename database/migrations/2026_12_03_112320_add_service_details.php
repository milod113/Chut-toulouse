<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chief_id')->nullable()->constrained('practitioners')->nullOnDelete();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('chief_id')->nullable()->constrained('practitioners')->nullOnDelete();
            $table->text('missions')->nullable();
            $table->text('missions_ar')->nullable();
            $table->string('location')->nullable();
            $table->string('location_ar')->nullable();
            $table->string('email')->nullable();
            $table->string('consultation_hours')->nullable();
            $table->string('consultation_hours_ar')->nullable();
            $table->unsignedInteger('beds')->nullable();
        });

        Schema::table('practitioners', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('role')->nullable();
            $table->string('role_ar')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_visible')->default(false);
        });

        Schema::create('acts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('preparation')->nullable();
            $table->text('preparation_ar')->nullable();
            $table->timestamps();
        });

        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('title_ar')->nullable();
            $table->string('type');
            $table->string('status');
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->timestamps();
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('authors');
            $table->string('journal')->nullable();
            $table->unsignedSmallInteger('year');
            $table->string('url')->nullable();
            $table->string('pdf')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
        Schema::dropIfExists('works');
        Schema::dropIfExists('acts');

        Schema::table('practitioners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn(['role', 'role_ar', 'photo', 'is_visible']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('chief_id');
            $table->dropColumn(['missions', 'missions_ar', 'location', 'location_ar', 'email', 'consultation_hours', 'consultation_hours_ar', 'beds']);
        });

        Schema::dropIfExists('units');
    }
};
