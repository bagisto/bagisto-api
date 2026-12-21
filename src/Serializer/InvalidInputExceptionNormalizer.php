<?php

namespace Webkul\BagistoApi\Serializer;

use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Webkul\BagistoApi\Exception\InvalidInputException;

class InvalidInputExceptionNormalizer implements NormalizerInterface
{
    /**
     * Normalize the exception into a 400 problem response.
     */
    public function normalize($exception, $format = null, array $context = []): array
    {
        return [
            'type' => '/errors/400',
            'title' => 'Bad Request',
            'status' => 400,
            'detail' => $exception->getMessage(),
            'error' => 'Invalid Input',
        ];
    }

    /**
     * Determine whether the data is an invalid input exception.
     */
    public function supportsNormalization($data, $format = null, array $context = []): bool
    {
        return $data instanceof InvalidInputException;
    }

    /**
     * Get the types this normalizer supports.
     */
    public function getSupportedTypes(?string $format): array
    {
        return [
            InvalidInputException::class => true,
        ];
    }
}
