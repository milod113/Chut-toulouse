<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Appels d'offres, concours, formations et agenda
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained()->cascadeOnDelete();
            $table->string('kind')->index();
            $table->string('reference')->nullable();
            $table->string('title');
            $table->string('title_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('location')->nullable();
            $table->string('location_ar')->nullable();
            $table->date('published_on')->nullable();
            $table->date('deadline')->nullable();
            $table->string('deadline_time', 5)->nullable();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->unsignedInteger('positions')->nullable();
            $table->string('outcome')->nullable();
            $table->string('file')->nullable();
            $table->string('result_file')->nullable();
            $table->timestamps();
        });

        // La page « Recrutement » de départ annonçait qu'aucun avis n'était publié sur le site.
        foreach (DB::table('pages')->where('slug', 'recrutement')->get() as $page) {
            DB::table('pages')->where('id', $page->id)->update([
                'content' => str_replace('Aucune offre n’est publiée sur ce site pour le moment.', 'Les avis sont publiés sur la page [Concours et recrutement](/concours).', $page->content),
                'content_ar' => $page->content_ar === null ? null : str_replace('لا توجد عروض منشورة على هذا الموقع حالياً.', 'تنشر الإعلانات في صفحة [المسابقات والتوظيف](/concours).', $page->content_ar),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
