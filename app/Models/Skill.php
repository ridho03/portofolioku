<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    use HasUniqueSlug;

    protected string $slugSource = 'name';

    protected $fillable = [
        'skill_category_id', 'name', 'slug', 'icon', 'proficiency_level',
        'proficiency_percentage', 'short_description', 'years_experience',
        'sort_order', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'proficiency_percentage' => 'integer',
            'years_experience' => 'decimal:1',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
