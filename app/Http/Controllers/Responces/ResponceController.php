<?php

namespace App\Http\Controllers\Responces;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ResponceController extends Controller
{
    public function success(mixed $data, ?int $status = 200, ?array $headers = [])
    {
        return response()->json([
            'status' => 'success',
            'data' => $data,
        ], $status, $headers);
    }

    public function Ok(string $message, ?array $headers = [])
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
        ], Response::HTTP_OK, $headers);
    }

    public function notFound(mixed $message, array $headers = [])
    {
        return response()->json([
            'status' => 'failed',
            'message' => $message,
        ], Response::HTTP_NOT_FOUND, $headers);
    }

    public function error(mixed $message, ?int $status, array $headers = [])
    {
        return response()->json([
            'status' => 'failed',
            'error' => [
                'message' => $message,
            ],
        ], $status, $headers);
    }
}
