<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Activity Log Database Connection
    |--------------------------------------------------------------------------
    |
    | Define the database connection to use for storing activity logs.
    | Useful for scaling when logs need to be saved in a separate database.
    |
    */
    'database_connection' => env('ACTIVITY_DB_CONNECTION', env('DB_CONNECTION', 'mysql')),

    /*
    |--------------------------------------------------------------------------
    | Activity Log Queue Enabled
    |--------------------------------------------------------------------------
    |
    | Determine if the activity logging should be pushed to queue.
    | Highly recommended in production to keep user request times fast.
    |
    */
    'queue_enabled' => env('ACTIVITY_QUEUE_ENABLED', false),
];
