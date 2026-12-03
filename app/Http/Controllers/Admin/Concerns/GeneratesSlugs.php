<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait GeneratesSlugs
{
    /**
     * @param  class-string<Model>  $model
     */
    private function uniqueSlug(string $model, string $title): string
    {
        $base = Str::limit(Str::slug($title), 200, '') ?: 'element';
        $slug = $base;

        for ($suffix = 2; $model::where('slug', $slug)->exists(); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
