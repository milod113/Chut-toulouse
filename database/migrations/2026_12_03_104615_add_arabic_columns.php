<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->string('summary_ar')->nullable();
            $table->longText('phones_ar')->nullable();
            $table->longText('content_ar')->nullable();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('name_ar')->nullable();
            $table->string('category_ar')->nullable();
            $table->longText('description_ar')->nullable();
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->string('name_ar')->nullable();
            $table->string('address_ar')->nullable();
            $table->longText('description_ar')->nullable();
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->string('category_ar')->nullable();
            $table->longText('excerpt_ar')->nullable();
            $table->longText('body_ar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['title_ar', 'summary_ar', 'phones_ar', 'content_ar']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['name_ar', 'category_ar', 'description_ar']);
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->dropColumn(['name_ar', 'address_ar', 'description_ar']);
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['title_ar', 'category_ar', 'excerpt_ar', 'body_ar']);
        });
    }
};
