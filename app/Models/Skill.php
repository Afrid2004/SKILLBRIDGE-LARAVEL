<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /** @use HasFactory<\Database\Factories\SkillFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    public function projects()
    {
        return $this->belongsToMany(Project::class)
            ->withPivot('is_active')
            ->withTimestamps();
    }
    public function freelancerProfiles()
    {
        return $this->belongsToMany(FreelancerProfile::class, 'freelancer_profile_skills');
    }
}
