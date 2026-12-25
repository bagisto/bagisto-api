<?php

namespace Webkul\BagistoApi\Support;

use Symfony\Component\HttpFoundation\Response;

class ProblemBody
{
    /**
     * Build the body of a refusal answered outside an operation: the problem fields, then `message`, `error` and any extras.
     */
    public static function make(int $status, string $message, string $error, array $extra = []): array
    {
        return [
            'type' => '/errors/'.$status,
            'title' => Response::$statusTexts[$status] ?? 'Error',
            'status' => $status,
            'detail' => $message,
            'message' => $message,
            'error' => $error,
            ...$extra,
        ];
    }
}
