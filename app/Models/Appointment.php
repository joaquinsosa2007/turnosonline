<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['doctor_id', 'patient_id', 'date', 'time', 'status'];

    // Relación con el doctor (usuario)
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Relación con el paciente (usuario)
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}