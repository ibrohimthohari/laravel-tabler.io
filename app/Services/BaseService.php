<?php

namespace App\Services;

abstract class BaseService
{
    // Common service methods can be placed here, e.g., logging, transaction wrappers
    
    /**
     * Helper to wrap a closure in a DB transaction
     */
    protected function executeInTransaction(\Closure $callback)
    {
        return \Illuminate\Support\Facades\DB::transaction($callback);
    }
}
