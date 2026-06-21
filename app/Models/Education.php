<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    /**
     * Nama tabel database yang digunakan model.
     */
    protected $table = 'educations';

    /**
     * Kolom yang boleh diisi melalui create dan update.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'institution_name',
        'degree',
        'field_of_study',
        'location',
        'start_year',
        'end_year',
        'is_current',
        'description',
        'institution_logo',
        'sort_order',
        'is_published',
    ];

    /**
     * Konversi tipe data atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_current' => 'boolean',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Menampilkan pendidikan yang dipublikasikan.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}