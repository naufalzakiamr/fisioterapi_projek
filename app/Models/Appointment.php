<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','therapist_id','scheduled_at','status','duration','patient_name','patient_age','patient_contact','medical_history','service_id'];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function therapist()
    {
        return $this->belongsTo(User::class, 'therapist_id');
    }

    public function checkins()
    {
        return $this->hasMany(Checkin::class);
    }

    public function service()
    {
        return $this->belongsTo(\App\Models\RefLayanan::class, 'service_id');
    }

    public function endTime()
    {
        return $this->scheduled_at->copy()->addMinutes($this->duration ?? 60);
    }
}
