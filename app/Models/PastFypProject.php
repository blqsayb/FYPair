<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastFypProject extends Model
{
    protected $fillable = [
        'title',
        'abstract',
        'keywords',
        'year',
        'supervisor_name',
        'embedding_vector',
    ];

    protected function casts(): array
    {
        return [
            'embedding_vector' => 'array',
        ];
    }
}
