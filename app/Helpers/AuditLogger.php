<?php

namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    /**
     * Record an audit log entry for the currently authenticated user.
     *
     * @param string      $action       Short action label, e.g. "Approved Appliance"
     * @param string      $module       Module name, e.g. "Appliances"
     * @param string|null $description  Human-readable sentence
     * @param mixed|null  $model        Eloquent model instance (optional)
     * @param array|null  $oldValues    Old attribute values (optional)
     * @param array|null  $newValues    New attribute values (optional)
     */
    public static function record(
        string $action,
        string $module,
        ?string $description = null,
        $model = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        $user = Auth::user();

        AuditLog::create([
            'user_id'      => $user?->id,
            'user_name'    => $user?->name,
            'user_role'    => $user?->role,
            'action'       => $action,
            'module'       => $module,
            'model_type'   => $model ? get_class($model) : null,
            'model_id'     => $model?->id,
            'description'  => $description,
            'old_values'   => $oldValues,
            'new_values'   => $newValues,
            'ip_address'   => Request::ip(),
            'user_agent'   => Request::userAgent(),
            'performed_at' => now(),
        ]);
    }

    /**
     * Record a system-level audit log entry (no authenticated user required).
     * Used for events like account lockout triggered at the login stage.
     *
     * @param string      $action       Short action label, e.g. "Account Locked"
     * @param string      $module       Module name, e.g. "Security"
     * @param string|null $description  Human-readable sentence
     * @param string|null $actorName    Name of the affected user (not the logged-in user)
     * @param string|null $actorRole    Role of the affected user
     * @param int|null    $actorId      ID of the affected user
     */
    public static function recordSystem(
        string $action,
        string $module,
        ?string $description = null,
        ?string $actorName = null,
        ?string $actorRole = null,
        ?int $actorId = null
    ): void {
        AuditLog::create([
            'user_id'      => $actorId,
            'user_name'    => $actorName ?? 'System',
            'user_role'    => $actorRole ?? 'system',
            'action'       => $action,
            'module'       => $module,
            'model_type'   => null,
            'model_id'     => null,
            'description'  => $description,
            'old_values'   => null,
            'new_values'   => null,
            'ip_address'   => Request::ip(),
            'user_agent'   => Request::userAgent(),
            'performed_at' => now(),
        ]);
    }
}
