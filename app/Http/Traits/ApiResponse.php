<?php

namespace App\Http\Traits;

trait ApiResponse
{
    /**
     * Success Response
     */
    public function success($data = null, $message = 'Success', $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    /**
     * Error Response
     */
    public function error($message = 'Something went wrong', $status = 500, $errors = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }
}