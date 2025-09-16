<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\DoctorSchedule;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        // Crear un doctor
        $doctor = Doctor::create([
            'name' => 'Dr. Juan Pérez',
            'specialty' => 'Cardiología'
        ]);

        // Horarios de lunes a viernes 08:00 a 12:00
        $days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

        foreach ($days as $day) {
            DoctorSchedule::create([
                'doctor_id' => $doctor->id,
                'day_of_week' => $day,
                'start_time' => '08:00:00',
                'end_time' => '12:00:00'
            ]);
        }
    }
}

