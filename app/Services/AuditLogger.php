<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    private const BLOCKED_KEYS = [
        'password',
        'password_confirmation',
        'remember_token',
        'token',
        'secret',
        'api_key',
    ];

    public static function log(
        string $action,
        string $outcome, // 'allowed' | 'denied'
        ?User $user = null,
        ?Model $auditable = null,
        array $metadata = []
    ): void {
        AuditLog::create([
            'user_id' => $user?->id,
            'role_name' => $user?->role?->name,
            'action' => $action,
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'outcome' => $outcome,
            'ip_address' => request()?->ip(),
            'user_agent' => substr((string) request()?->userAgent(), 0, 500),
            'metadata' => self::sanitize($metadata),
        ]);
    }

    private static function sanitize(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), self::BLOCKED_KEYS, true)) {
                continue;
            }
            $clean[$key] = is_array($value) ? self::sanitize($value) : $value;
        }
        return $clean;
    }
}