<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model): void {
            $source = $model->slugSource ?? 'name';
            $value = $model->{$source} ?? $model->title ?? $model->name ?? 'item';

            if (! $model->slug || $model->isDirty($source)) {
                $base = Str::slug($value) ?: Str::random(8);
                $slug = $base;
                $number = 2;

                while (
                    static::query()
                        ->where('slug', $slug)
                        ->when(
                            $model->exists,
                            fn ($query) => $query->whereKeyNot($model->getKey())
                        )
                        ->exists()
                ) {
                    $slug = $base.'-'.$number++;
                }

                $model->slug = $slug;
            }
        });
    }
}
