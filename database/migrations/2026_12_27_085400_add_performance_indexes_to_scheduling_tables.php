<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->index(['patient_id', 'status'], 'idx_appointments_patient_status');
            $table->index(['staff_id', 'appointment_date'], 'idx_appointments_staff_date');
            $table->index(['status', 'appointment_date'], 'idx_appointments_status_date');
        });

        Schema::table('appointment_slots', function (Blueprint $table) {
            $table->index(['slot_date', 'is_available'], 'idx_slots_date_available');
            $table->index(['service_id', 'slot_date'], 'idx_slots_service_date');
        });

        Schema::table('appointment_logs', function (Blueprint $table) {
            $table->index(['appointment_id', 'created_at'], 'idx_logs_appointment_created');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read'], 'idx_notifications_user_read');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointments_patient_status');
            $table->dropIndex('idx_appointments_staff_date');
            $table->dropIndex('idx_appointments_status_date');
        });

        Schema::table('appointment_slots', function (Blueprint $table) {
            $table->dropIndex('idx_slots_date_available');
            $table->dropIndex('idx_slots_service_date');
        });

        Schema::table('appointment_logs', function (Blueprint $table) {
            $table->dropIndex('idx_logs_appointment_created');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notifications_user_read');
        });
    }
};