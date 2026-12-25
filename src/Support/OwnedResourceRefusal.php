<?php

namespace Webkul\BagistoApi\Support;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;

class OwnedResourceRefusal
{
    /**
     * Refuse a row the caller's own query missed: 403 when another identified account owns it, else 404.
     */
    public static function make(
        Builder $query,
        mixed $id,
        string $notFoundMessage,
        ?int $callerId,
        ?string $ownerRelation = null,
        string $ownerColumn = 'customer_id'
    ): AuthorizationException|ResourceNotFoundException {
        return self::ownedByAnother($query, $id, $callerId, $ownerRelation, $ownerColumn)
            ? self::forbidden()
            : new ResourceNotFoundException($notFoundMessage);
    }

    /**
     * Refuse a record by the owner a repository returned for it: 403 when another account owns it, else 404.
     */
    public static function forOwner(
        mixed $ownerId,
        string $notFoundMessage,
        ?int $callerId
    ): AuthorizationException|ResourceNotFoundException {
        return self::ownerIsAnother($ownerId, $callerId)
            ? self::forbidden()
            : new ResourceNotFoundException($notFoundMessage);
    }

    /**
     * The 403 for a resource that belongs to someone else.
     */
    public static function forbidden(): AuthorizationException
    {
        return new AuthorizationException(__('bagistoapi::app.graphql.auth.resource-forbidden'));
    }

    /**
     * Whether an identified caller asks for a row another identified account owns; never true for a guest.
     */
    public static function ownedByAnother(
        Builder $query,
        mixed $id,
        ?int $callerId,
        ?string $ownerRelation = null,
        string $ownerColumn = 'customer_id'
    ): bool {
        if (
            $callerId === null
            || ! ctype_digit((string) $id)
        ) {
            return false;
        }

        $ownedByAnother = fn (Builder $owned) => $owned
            ->whereNotNull($ownerColumn)
            ->where($ownerColumn, '!=', $callerId);

        $query->whereKey((int) $id);

        return $ownerRelation
            ? $query->whereHas($ownerRelation, $ownedByAnother)->exists()
            : $ownedByAnother($query)->exists();
    }

    /**
     * Whether an identified caller asks for a record whose known owner is another account; never true for a guest.
     */
    public static function ownerIsAnother(mixed $ownerId, ?int $callerId): bool
    {
        if (
            $callerId === null
            || ! ctype_digit((string) $ownerId)
        ) {
            return false;
        }

        return (int) $ownerId !== $callerId;
    }
}
