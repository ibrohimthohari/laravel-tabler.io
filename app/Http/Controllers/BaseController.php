<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

abstract class BaseController extends Controller
{
    /**
     * Send standard JSON response.
     */
    protected function jsonResponse($data = [], $message = 'Success', $success = true, $statusCode = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data'    => $data
        ], $statusCode);
    }

    /**
     * Send error JSON response.
     */
    protected function jsonError($message = 'Error', $statusCode = 400, $data = [])
    {
        return $this->jsonResponse($data, $message, false, $statusCode);
    }
}
