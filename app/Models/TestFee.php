<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestFee extends Model
{
    protected $fillable = [
        'test_name',
        'description',
        'fee',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
        ];
    }
}