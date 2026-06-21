<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'visitor_hash', 'path', 'page_type', 'reference_id', 'referrer',
        'device_type', 'browser', 'operating_system', 'visited_at',
    ];

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }
}
