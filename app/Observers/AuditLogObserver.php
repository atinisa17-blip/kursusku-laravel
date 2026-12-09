<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    private function record(Model $model, string $action): void
    {
        $user = Auth::user();

        // Pengunjung hanya dicatat untuk CREATE Enrollment
        if (!$user && !($model instanceof Enrollment && $action === 'CREATE')) {
            return;
        }

        $module = class_basename($model);

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Pengunjung',
            'role' => $user?->role ?? 'visitor',
            'action' => $action,
            'module' => $module,
            'record_id' => $model->getKey(),
            'description' => $this->description($model, $action),
            'ip_address' => request()->ip(),
        ]);
    }

    private function description(Model $model, string $action): string
    {
        $name = $model->name
            ?? $model->code
            ?? ('ID ' . $model->getKey());

        $verb = match ($action) {
            'CREATE' => 'Menambahkan',
            'UPDATE' => 'Mengubah',
            'DELETE' => 'Menghapus',
            default => $action,
        };

        return $verb . ' ' . class_basename($model) . ' ' . $name;
    }

    public function created(Model $model): void
    {
        $this->record($model, 'CREATE');
    }

    public function updated(Model $model): void
    {
        $this->record($model, 'UPDATE');
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'DELETE');
    }
}
