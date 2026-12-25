<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function success(
        mixed $data = null,
        string $message = 'عملیات با موفقیت انجام شد.',
        int $status = 200,
    ): JsonResponse {
        $payload = [
            'status' => 'success',
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    protected function created(
        mixed $data = null,
        string $message = 'با موفقیت ایجاد شد.',
    ): JsonResponse {
        return $this->success($data, $message, 201);
    }

    protected function error(
        string $message = 'خطایی رخ داده است.',
        int $status = 400,
        mixed $errors = null,
    ): JsonResponse {
        $payload = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    protected function noContent(): JsonResponse
    {
        return response()->json(null, 204);
    }
}
