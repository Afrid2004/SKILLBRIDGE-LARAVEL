<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    //
    protected $fillable = [
        'project_id',
        'freelancer_id',
        'cover_letter',
        'bid_amount',
        'delivery_time',
        'attachments',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
            'bid_amount' => 'decimal:2',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}
