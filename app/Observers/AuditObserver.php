<?php

namespace App\Observers;

use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Security\SecurityAlertService;
use App\Models\Shared\MinistryApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Writes who added, changed or deleted a sensitive record. Only the names of the changed fields are kept.
 */
class AuditObserver
{
    /** Changes that happen by themselves, or have a line of their own. */
    private const QUIET = ['created_at', 'updated_at', 'updated_by', 'remember_token', 'email_verified_at',
        'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at'];

    public function __construct(private AuditLogger $audit, private SecurityAlertService $alerts) {}

    public function created(Model $model): void
    {
        $this->audit->log('created', $model, $model instanceof User ? ['role' => $model->roletype] : []);

        if ($model instanceof User && $model->worksInOffice()) {
            $this->alerts->raise("office-account|{$model->id}", 'A new account with access to the back office was added.');
        }
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        if ($model instanceof User && isset($changes['roletype'])) {
            $this->audit->log('role.changed', $model, ['from' => $model->getOriginal('roletype'), 'to' => $model->roletype]);

            if ($model->worksInOffice()) {
                $this->alerts->raise("role|{$model->id}|{$model->roletype}", 'The role of an account was changed, and it can now use the back office.');
            }
        }

        if ($model instanceof User && isset($changes['password'])) {
            $this->audit->log('password.changed', $model);
        }

        if ($model instanceof MinistryApplication && isset($changes['status'])) {
            $this->audit->log('application.decided', $model, ['from' => $model->getOriginal('status'), 'to' => $model->status]);
        }

        $fields = array_values(array_diff(array_keys($changes), [...self::QUIET, 'roletype', 'password', 'status']));

        if ($fields) {
            $this->audit->log('updated', $model, ['fields' => $fields]);
        }
    }

    public function deleted(Model $model): void
    {
        $this->audit->log('deleted', $model);
    }

    public function restored(Model $model): void
    {
        $this->audit->log('restored', $model);
    }
}
