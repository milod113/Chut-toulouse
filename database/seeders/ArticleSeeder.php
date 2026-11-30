<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            ['Inauguration du nouveau plateau d’imagerie', 'Innovation', 'images/news-1.svg'],
            ['Journée portes ouvertes des écoles de santé', 'Formation', 'images/news-2.svg'],
            ['Un nouvel essai clinique en cardiologie', 'Recherche', 'images/news-3.svg'],
            ['Campagne de don du sang : mobilisons-nous', 'Vie de l’hôpital', 'images/news-2.svg'],
            ['Le service de pédiatrie fait peau neuve', 'Patients', 'images/news-1.svg'],
            ['Recrutement : nos métiers vous attendent', 'Recrutement', 'images/news-3.svg'],
        ];

        foreach ($articles as $i => [$title, $category, $image]) {
            Article::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'category' => $category,
                'image' => $image,
                'excerpt' => 'Texte d’introduction de l’actualité. Remplacez ce contenu par vos propres informations.',
                'body' => "<p>Ceci est un contenu d'exemple. Modifiez-le dans <code>database/seeders/ArticleSeeder.php</code> ou directement en base de données.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus.</p>",
                'published_at' => now()->subDays($i * 6)->toDateString(),
            ]);
        }
    }
}
