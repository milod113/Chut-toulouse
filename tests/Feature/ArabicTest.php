<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ArabicTest extends TestCase
{
    use RefreshDatabase;

    public function test_switches_the_public_site_to_arabic_right_to_left(): void
    {
        $this->seed();

        $this->from('/services')->get('/langue/ar')->assertRedirect('/services');

        $this->get('/')->assertSee('<html lang="ar" dir="rtl">', false)->assertSee('حجز موعد');
        $this->get('/services/cardiologie')->assertSee('أمراض القلب');
        $this->get('/pages/urgences')->assertSee('الاستعجالات')->assertSee('href="tel:1021"', false);
    }

    public function test_renders_every_public_page_in_arabic(): void
    {
        $this->seed();
        $this->withSession(['locale' => 'ar']);

        $urls = ['/', '/services', '/professionnels', '/etablissements', '/etablissements/chu-dr-tidjani-damerdji', '/actualites', '/recherche?q=قلب', '/a-propos', '/plan-du-site', '/credits-photos', '/en-construction'];

        foreach (Page::pluck('slug') as $slug) {
            $urls[] = "/pages/{$slug}";
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk()->assertSee('dir="rtl"', false);
        }
    }

    public function test_shows_the_french_text_when_there_is_no_arabic_version(): void
    {
        Service::create(['name' => 'Urologie', 'slug' => 'urologie']);

        $this->withSession(['locale' => 'ar'])->get('/services/urologie')->assertSee('Urologie');
    }

    public function test_keeps_the_admin_area_in_french(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertSee('<html lang="fr">', false);
    }

    public function test_rejects_an_unknown_language(): void
    {
        $this->get('/langue/de')->assertNotFound();
    }

    public function test_translates_every_interface_text_into_arabic(): void
    {
        $arabic = json_decode(File::get(lang_path('ar.json')), true, flags: JSON_THROW_ON_ERROR);

        $texts = collect(File::allFiles(resource_path('views')))
            ->flatMap(function ($file): array {
                preg_match_all("/__\\('((?:[^'\\\\]|\\\\.)*)'/", $file->getContents(), $matches);

                return array_map('stripslashes', $matches[1]);
            })
            ->merge(collect(config('hopital.menu'))->keys())
            ->merge(collect(config('hopital.menu'))->flatMap(fn (array $columns): array => array_keys($columns)))
            ->merge(collect(config('hopital.menu'))->flatMap(fn (array $columns): array => collect($columns)->flatMap(fn (array $links): array => array_keys($links))->all()))
            ->merge(array_keys(config('hopital.top_links')))
            ->merge(array_values(config('hopital.figures')))
            ->merge(Page::SECTIONS)
            ->unique();

        $this->assertSame([], $texts->reject(fn (string $text): bool => isset($arabic[$text]))->values()->all());
    }
}
