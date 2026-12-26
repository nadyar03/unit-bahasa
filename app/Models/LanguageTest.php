<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageTest extends Model
{
    protected $fillable = [
        'test_name',
        'slug',
        'test_date',
        'start_time',
        'end_time',
        'location',
        'quota',
        'fee',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'test_date' => 'date',
            'fee' => 'decimal:2',
        ];
    }
}