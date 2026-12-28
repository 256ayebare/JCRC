<?php

namespace Database\Seeders;

use App\Models\AppointmentSlot;
use App\Models\AppointmentService;
use App\Models\PatientProfile;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'ayebarepaul24@gmail.com'],
            [
                'name' => 'System Administrator',
                'phone' => '+256780372804',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('ayebare@123456'),
            ]
        );

        $doctor = User::firstOrCreate(
            ['email' => 'doctor@jcrc.org.ug'],
            [
                'name' => 'Dr. Ayebare Paul',
                'phone' => '+256780372804',
                'role' => 'Doctor',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        StaffProfile::firstOrCreate(
            ['user_id' => $doctor->id],
            [
                'staff_number' => 'STF-001',
                'department' => 'HIV Care & Clinical Research',
                'specialty' => 'Infectious Diseases Specialist',
            ]
        );

        User::firstOrCreate(
            ['email' => 'reception@jcrc.org.ug'],
            [
                'name' => 'Grace Okello',
                'phone' => '+256700000003',
                'role' => 'receptionist',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        $patient = User::firstOrCreate(
            ['email' => 'patient@jcrc.org.ug'],
            [
                'name' => 'John Mukasa',
                'phone' => '+256700000004',
                'role' => 'patient',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        PatientProfile::firstOrCreate(
            ['user_id' => $patient->id],
            [
                'patient_number' => 'JCRC-2026-0001',
                'gender' => 'Male',
            ]
        );

        $services = [
            ['name' => 'General Consultation', 'description' => 'Routine medical check-up and consultation.', 'duration_minutes' => 30, 'is_active' => true],
            ['name' => 'HIV Care & Follow-up', 'description' => 'Scheduled follow-up for ongoing HIV care.', 'duration_minutes' => 30, 'is_active' => true],
            ['name' => 'Clinical Research Screening', 'description' => 'Initial appointment for clinical research participants.', 'duration_minutes' => 45, 'is_active' => true],
            ['name' => 'Pediatric Consultation', 'description' => 'Specialized outpatient care for children.', 'duration_minutes' => 30, 'is_active' => true],
        ];

        foreach ($services as $service) {
            AppointmentService::firstOrCreate(['name' => $service['name']], $service);
        }
        $allServices = AppointmentService::all();
foreach ($allServices as $service) {
    for ($day = 1; $day <= 3; $day++) {
        $date = now()->addDays($day)->toDateString();

        AppointmentSlot::firstOrCreate(
            [
                'staff_id' => $doctor->id,
                'service_id' => $service->id,
                'slot_date' => $date,
                'start_time' => '09:00:00',
            ],
            [
                'end_time' => '09:30:00',
                'max_patients' => 2,
                'booked_count' => 0,
                'is_available' => true,
            ]
        );

        AppointmentSlot::firstOrCreate(
            [
                'staff_id' => $doctor->id,
                'service_id' => $service->id,
                'slot_date' => $date,
                'start_time' => '11:00:00',
            ],
            [
                'end_time' => '11:30:00',
                'max_patients' => 1,
                'booked_count' => 0,
                'is_available' => true,
            ]
        );
     }
}
     $allServices = AppointmentService::all();
foreach ($allServices as $service) {
    for ($day = 1; $day <= 3; $day++) {
        $date = now()->addDays($day)->toDateString();

        AppointmentSlot::firstOrCreate(
            [
                'staff_id' => $doctor->id,
                'service_id' => $service->id,
                'slot_date' => $date,
                'start_time' => '09:00:00',
            ],
            [
                'end_time' => '09:30:00',
                'max_patients' => 2,
                'booked_count' => 0,
                'is_available' => true,
            ]
        );

        AppointmentSlot::firstOrCreate(
            [
                'staff_id' => $doctor->id,
                'service_id' => $service->id,
                'slot_date' => $date,
                'start_time' => '11:00:00',
            ],
            [
                'end_time' => '11:30:00',
                'max_patients' => 1,
                'booked_count' => 0,
                'is_available' => true,
            ]
        );
    }
}
    }
}