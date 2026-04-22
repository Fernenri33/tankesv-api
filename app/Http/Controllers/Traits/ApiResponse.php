<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

trait ApiResponse
{
    protected function successResponse(mixed $data, string $message = 'Success', int $status = HttpResponse::HTTP_OK): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => __($message),
            'data' => $data,
        ], $status);
    }

    protected function createdResponse(mixed $data, string $message = 'Created'): JsonResponse
    {
        return $this->successResponse($data, $message, HttpResponse::HTTP_CREATED);
    }

    protected function errorResponse(string $message, int $status = HttpResponse::HTTP_BAD_REQUEST, array $errors = []): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => __($message),
        ];

        if (!empty($errors)) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    protected function noContentResponse(): HttpResponse
    {
        return response()->noContent();
    }
}
