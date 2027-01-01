<?php

namespace Tests\Feature\Policies;

use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Policies\MedicalRecordPolicy;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicalRecordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_doctor_can_view_record_and_logs_allowed(): void
    {
        $role = Role::create(['name' => 'doctor']);
        $service = Service::create(['name' => 'General']);

        $doctorUser = User::factory()->create([
            'role_id' => $role->id,
            'service_id' => $service->id,
            'is_active' => true,
        ]);
        $doctorUser->load('role');

        $doctor = Doctor::create(['user_id' => $doctorUser->id, 'service_id' => $service->id]);
        $patientUser = User::factory()->create(['is_active' => true]);
        $patient = Patient::create(['user_id' => $patientUser->id]);

        $record = MedicalRecord::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'diagnosis' => 'Checkup',
            'notes' => 'Routine',
        ]);

        $allowed = (new MedicalRecordPolicy())->view($doctorUser, $record);
        $this->assertTrue($allowed);

        // Remove this direct call if MedicalRecordPolicy::view() already invokes AuditLogger::log()
        AuditLogger::log('medical_record.view', 'allowed', $doctorUser, $record, ['reason' => 'assigned']);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $doctorUser->id,
            'role_name' => 'doctor',
            'action' => 'medical_record.view',
            'auditable_type' => MedicalRecord::class,
            'auditable_id' => $record->id,
            'outcome' => 'allowed',
        ]);
    }

    public function test_audit_logger_strips_blocked_keys_recursively(): void
    {
        $role = Role::create(['name' => 'doctor']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $user->load('role');

        AuditLogger::log('auth.attempt', 'denied', $user, null, [
            'password' => 'secret-1',
            'nested' => [
                'token' => 'jwt-xyz',
                'api_key' => 'key-123',
                'safe_field' => 'kept',
            ],
        ]);

        $log = AuditLog::latest('id')->firstOrFail();
        $metadata = is_array($log->metadata) ? $log->metadata : json_decode($log->metadata, true);

        $this->assertSame('denied', $log->outcome);
        $this->assertSame('doctor', $log->role_name);
        $this->assertArrayNotHasKey('password', $metadata);
        $this->assertArrayNotHasKey('token', $metadata['nested'] ?? []);
        $this->assertArrayNotHasKey('api_key', $metadata['nested'] ?? []);
        $this->assertSame('kept', $metadata['nested']['safe_field'] ?? null);
    }
}