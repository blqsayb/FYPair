<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'body',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function scopeBetween($query, int $a, int $b)
    {
        return $query->where(function ($q) use ($a, $b) {
            $q->where(fn ($w) => $w->where('sender_id', $a)->where('receiver_id', $b))
                ->orWhere(fn ($w) => $w->where('sender_id', $b)->where('receiver_id', $a));
        });
    }
}
