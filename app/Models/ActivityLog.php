<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'event',
        'reference_type',
        'reference_id',
        'user_id',
        'old_values',
        'new_values',
        'changed_fields',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values'     => 'array',
        'new_values'     => 'array',
        'changed_fields' => 'array',
    ];

    /**
     * Dynamically set connection from config
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setConnection(config('activity.database_connection', 'pgsql'));
    }

    /**
     * Polymorphic relation to subject models
     */
    public function reference()
    {
        return $this->morphTo();
    }

    /**
     * Relation to user who performed the activity
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
