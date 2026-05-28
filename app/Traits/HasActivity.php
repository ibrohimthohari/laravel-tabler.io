<?php

namespace App\Traits;

use App\Models\ActivityLog;
use App\Services\ActivityLogger;

trait HasActivity
{
    /**
     * Boot the trait and hook into Eloquent model events
     */
    protected static function bootHasActivity(): void
    {
        static::created(function ($model) {
            app(ActivityLogger::class)->log($model, 'created');
        });

        static::updated(function ($model) {
            app(ActivityLogger::class)->log($model, 'updated');
        });

        static::deleted(function ($model) {
            app(ActivityLogger::class)->log($model, 'deleted');
        });
    }

    /**
     * Morph relation to ActivityLog
     */
    public function activities()
    {
        return $this->morphMany(ActivityLog::class, 'reference');
    }

    /**
     * Get fields that should be ignored during logging
     */
    public function getIgnoreActivityFields(): array
    {
        return $this->ignoreActivityFields ?? ['updated_at', 'created_at', 'deleted_at', 'password', 'remember_token'];
    }
}
