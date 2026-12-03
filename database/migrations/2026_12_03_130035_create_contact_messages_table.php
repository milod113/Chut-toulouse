<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 12)->unique();
            $table->string('type');
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            // Données personnelles chiffrées par le modèle : colonnes en texte long.
            $table->text('name');
            $table->text('email')->nullable();
            $table->text('phone')->nullable();
            $table->text('subject');
            $table->longText('message');
            $table->longText('note')->nullable();
            $table->string('locale', 2);
            $table->string('status')->default('Nouveau')->index();
            $table->timestamps();
        });

        $this->updatePrivacyPage();
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }

    /**
     * La page « Données personnelles » de départ annonçait qu’aucun formulaire n’existait.
     * Seule cette phrase est remplacée ; un texte déjà réécrit n’est pas touché.
     */
    private function updatePrivacyPage(): void
    {
        $page = DB::table('pages')->where('slug', 'donnees-personnelles')->first();

        if ($page === null) {
            return;
        }

        DB::table('pages')->where('id', $page->id)->update([
            'content' => str_replace('Le site public ne contient pas de formulaire de collecte. Il utilise des cookies techniques nécessaires à son fonctionnement, et le serveur peut enregistrer l’adresse IP et la page demandée.', 'Le formulaire de contact enregistre votre nom, votre adresse e-mail ou votre numéro de téléphone, l’objet et le texte de votre message. Ces données servent uniquement à traiter votre demande ; elles sont chiffrées dans la base et réservées aux personnes autorisées. Le site utilise aussi des cookies techniques nécessaires à son fonctionnement, et le serveur peut enregistrer l’adresse IP et la page demandée.', $page->content),
            'content_ar' => $page->content_ar === null ? null : str_replace('لا يحتوي الموقع العمومي على استمارة لجمع المعطيات. يستعمل ملفات تعريف الارتباط التقنية الضرورية لعمله، وقد يسجل الخادم عنوان IP والصفحة المطلوبة.', 'تسجل استمارة الاتصال اسمك وبريدك الإلكتروني أو رقم هاتفك وموضوع رسالتك ونصها. تستعمل هذه المعطيات لمعالجة طلبك فقط، وهي مشفرة في قاعدة البيانات ولا يطلع عليها إلا الأشخاص المرخص لهم. كما يستعمل الموقع ملفات تعريف الارتباط التقنية الضرورية لعمله، وقد يسجل الخادم عنوان IP والصفحة المطلوبة.', $page->content_ar),
        ]);
    }
};
