<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Standard AJAX Response
     */
    protected function ajaxResponse($success, $message, $data = [], $code = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * DataTables Response Helper
     */
    protected function dataTableResponse($data, $recordsTotal, $recordsFiltered)
    {
        return response()->json([
            'draw' => request()->get('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    /**
     * Respond with success JSON
     */
    protected function respondSuccess($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Respond with error JSON
     */
    protected function respondError($message = 'Error', $code = 400, $data = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Respond with server error JSON
     */
    protected function respondServerError(\Throwable $e, $message = 'System error occurred.')
    {
        \Log::error($e->getMessage(), ['exception' => $e]);
        
        $msg = config('app.debug') ? $e->getMessage() : $message;
        
        return response()->json([
            'success' => false,
            'message' => $msg,
            'data' => null
        ], 500);
    }
}
