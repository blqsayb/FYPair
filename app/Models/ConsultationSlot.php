<?php

namespace App\Models;

use App\Enums\ConsultationMode;
use Illuminate\Database\Eloquent\Model;

class ConsultationSlot extends Model
{
    protected $fillable = [
        'supervisor_id',
        'slot_date',
        'start_time',
        'end_time',
        'mode',
        'is_booked',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
            'week_start' => 'date',
            'mode' => ConsultationMode::class,
            'is_booked' => 'boolean',
        ];
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function consultation()
    {
        return $this->hasOne(Consultation::class, 'slot_id')->latestOfMany();
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'slot_id');
    }
}
