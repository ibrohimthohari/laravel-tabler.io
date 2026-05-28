<?php

namespace App\Services;

use App\Models\ActivityLog;

class LogActivityService
{
    /**
     * Paginate activities for the index list view
     */
    public function paginateView(?string $dateFrom = null, ?string $dateTo = null, ?string $userId = null, ?string $activity = null, int $limit = 10)
    {
        $query = ActivityLog::with('user');

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($userId) {
            $query->where('user_id', $userId);
        }
        if ($activity) {
            $query->where(function ($q) use ($activity) {
                $q->where('event', 'like', "%{$activity}%")
                  ->orWhere('reference_type', 'like', "%{$activity}%")
                  ->orWhere('ip_address', 'like', "%{$activity}%");
            });
        }

        return $query->latest()->paginate($limit);
    }

    /**
     * Deprecated manual logging method, now routed through ActivityLogger service.
     * Retained here for backward compatibility.
     */
    public function log($userId, $event, $description = null, $model = null, $oldValues = null, $newValues = null)
    {
        return ActivityLog::create([
            'event'          => $event,
            'reference_type' => $model ? get_class($model) : 'system',
            'reference_id'   => $model ? $model->id : 0,
            'user_id'        => $userId,
            'description'    => $description,
            'old_values'     => $oldValues,
            'new_values'     => $newValues,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);
    }
}
