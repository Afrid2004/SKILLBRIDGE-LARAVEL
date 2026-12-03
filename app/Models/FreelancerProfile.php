<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerProfile extends Model
{
    //
    protected $fillable = [
        'user_id',
        'profile_photo',
        'professional_title',
        'about',
        'experience_level',
        'hourly_rate',
        'location',
        'website',
        'github',
        'linkedin',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'hourly_rate' => 'decimal:2',
        ];
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'freelancer_profile_skills');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
