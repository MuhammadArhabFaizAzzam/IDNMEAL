<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'address',
        'nisn',
        'position',
        'education',
        'experience',
        'work_experience',
        'skills',
        'portfolio_url',
        'cover_letter',
        'expected_salary',
        'available_date',
        'n8n_status',
        'n8n_response',
        'n8n_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'n8n_sent_at' => 'datetime',
        ];
    }
}
