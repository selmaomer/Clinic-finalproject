<?php

namespace App\Models;

use App\Enums\AppointmentEnums;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;
    protected  $fillable=[
        'patient_name',
        'patient_email',
        'patient_phone',
        'appointment_date',
        'doctor_id',
        'status'
    ];
    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }
    protected $casts = [
    'status' => AppointmentEnums::class,
];
}
