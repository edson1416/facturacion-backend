<?php

namespace App\utils;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(string $message,$data = null, int $code = 200): JsonResponse{
        return response()->json([
            'status' => $code,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public static function error(string $message, int $code = 500, $data = null): JsonResponse{
        return response()->json([
            'status' => $code,
            'message' => $message,
            'data' => $data
        ], $code);
    }
}
