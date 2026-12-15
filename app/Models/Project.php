<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'client_id',
        'category_id',
        'title',
        'description',
        'attachments',
        'budget_type',
        'budget_min',
        'budget_max',
        'experience_level',
        'deadline',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
            'deadline' => 'date',
            'is_active' => 'boolean',
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
        ];
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class)
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }
}
