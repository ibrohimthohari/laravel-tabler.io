<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use App\Jobs\LogActivityJob;
use App\Models\ActivityLog;

class ActivityLogger
{
    /**
     * Log model mutations
     */
    public function log(Model $model, string $event): void
    {
        $ignoreFields = method_exists($model, 'getIgnoreActivityFields')
            ? $model->getIgnoreActivityFields()
            : ['updated_at', 'created_at', 'deleted_at', 'password', 'remember_token'];

        $oldValues = null;
        $newValues = null;
        $changedFields = null;

        if ($event === 'created') {
            $newValues = array_diff_key($model->getAttributes(), array_flip($ignoreFields));
        } elseif ($event === 'deleted') {
            $oldValues = array_diff_key($model->getOriginal(), array_flip($ignoreFields));
        } elseif ($event === 'updated') {
            $dirty = $model->getDirty();
            $changes = [];
            $olds = [];
            $news = [];

            foreach ($dirty as $key => $newValue) {
                if (in_array($key, $ignoreFields)) {
                    continue;
                }

                $oldValue = $model->getOriginal($key);

                // Compare values
                if ($oldValue !== $newValue) {
                    $changes[] = $key;
                    $olds[$key] = $oldValue;
                    $news[$key] = $newValue;
                }
            }

            // If no tracked columns changed, do not log
            if (empty($changes)) {
                return;
            }

            $oldValues = $olds;
            $newValues = $news;
            $changedFields = $changes;
        }

        $logData = [
            'event'          => $event,
            'reference_type' => get_class($model),
            'reference_id'   => $model->getKey(),
            'user_id'        => auth()->id(),
            'old_values'     => $oldValues,
            'new_values'     => $newValues,
            'changed_fields' => $changedFields,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        if (config('activity.queue_enabled', false)) {
            dispatch(new LogActivityJob($logData));
        } else {
            ActivityLog::create($logData);
        }
    }
}
