<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupervisorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'expertise_areas',
        'research_interests',
        'bio',
        'max_capacity',
        'current_load',
        'embedding_vector',
        'embedding_generated_at',
    ];

    protected function casts(): array
    {
        return [
            'embedding_vector' => 'array',
            'embedding_generated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function availableSlots(): int
    {
        return max(0, $this->max_capacity - $this->current_load);
    }

    public function isFull(): bool
    {
        return $this->current_load >= $this->max_capacity;
    }

    public function expertiseTags(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->expertise_areas ?? ''))));
    }
}
