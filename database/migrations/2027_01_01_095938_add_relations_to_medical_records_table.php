<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->foreignId('patient_id')->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->after('patient_id')->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->after('service_id')->constrained()->nullOnDelete();
            $table->text('diagnosis')->nullable()->after('appointment_id');
            $table->text('notes')->nullable()->after('diagnosis');
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('appointment_id');
            $table->dropConstrainedForeignId('service_id');
            $table->dropConstrainedForeignId('doctor_id');
            $table->dropConstrainedForeignId('patient_id');
            $table->dropColumn(['diagnosis', 'notes']);
        });
    }
};
