<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'professional_title', 'short_description',
        'biography', 'profile_photo', 'cover_image', 'public_email', 'phone',
        'whatsapp_number', 'location', 'availability_status',
        'years_experience', 'completed_projects',
    ];

    protected function casts(): array
    {
        return ['years_experience' => 'integer', 'completed_projects' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
