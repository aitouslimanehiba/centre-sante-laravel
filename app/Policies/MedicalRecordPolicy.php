<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;
use App\Services\AuditLogger;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $record): bool
    {
        $role = $user->role?->name;

        $allowed = match ($role) {
            'admin' => true,
            'doctor' => $record->doctor?->user_id === $user->id,
            'nurse' => $user->service_id !== null && $record->service_id === $user->service_id,
            'patient' => $record->patient?->user_id === $user->id,
            default => false, // receptionist & unknown roles denied by default
        };

        AuditLogger::log(
            action: 'medical_record.view',
            outcome: $allowed ? 'allowed' : 'denied',
            user: $user,
            auditable: $record,
            metadata: ['reason' => $allowed ? 'policy_passed' : 'idor_or_role_denied']
        );

        return $allowed;
    }

    public function update(User $user, MedicalRecord $record): bool
    {
        $allowed = $user->role?->name === 'doctor'
            && $record->doctor?->user_id === $user->id;

        AuditLogger::log(
            action: 'medical_record.update',
            outcome: $allowed ? 'allowed' : 'denied',
            user: $user,
            auditable: $record
        );

        return $allowed;
    }
}
