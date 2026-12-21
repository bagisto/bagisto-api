<?php

namespace Webkul\BagistoApi\Service;

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class GenericIdNormalizer
{
    /**
     * Extract the numeric id from a bare number or an IRI such as `/api/shop/countries/1`, or null when neither.
     */
    public static function extractNumericId(mixed $id): ?int
    {
        if (is_numeric($id)) {
            return intval($id);
        }

        if (
            is_string($id)
            && str_contains($id, '/')
        ) {
            $parts = explode('/', $id);
            $lastPart = end($parts);

            if (is_numeric($lastPart)) {
                return intval($lastPart);
            }
        }

        return null;
    }

    /**
     * Build the storefront IRI of a resource from its kebab-case path segment and numeric id.
     */
    public static function toIri(int $id, string $resourceName): string
    {
        return "/api/shop/{$resourceName}/{$id}";
    }

    /**
     * Tell whether the id is a storefront IRI.
     */
    public static function isIri(mixed $id): bool
    {
        return is_string($id)
            && str_starts_with($id, '/api/shop/');
    }

    /**
     * Tell whether the id is numeric.
     */
    public static function isNumeric(mixed $id): bool
    {
        return is_numeric($id);
    }

    /**
     * Extract the numeric id, failing with the given `bagistoapi::app.graphql.*` message when there is none.
     *
     * @throws BadRequestHttpException
     */
    public static function validateAndExtract(mixed $id, string $errorMessageKey): int
    {
        $numericId = self::extractNumericId($id);

        if ($numericId === null) {
            throw new BadRequestHttpException(
                __("bagistoapi::app.graphql.{$errorMessageKey}")
            );
        }

        return $numericId;
    }
}
