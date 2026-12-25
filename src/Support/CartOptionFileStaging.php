<?php

namespace Webkul\BagistoApi\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CartOptionFileStaging
{
    /**
     * Disk and directory the staged uploads live on.
     */
    public const DISK = 'private';

    /**
     * The stage dir constant.
     */
    public const STAGE_DIR = 'cart-uploads';

    /**
     * How long a staged upload stays resolvable — follows the store's session lifetime.
     */
    public function ttlMinutes(): int
    {
        return (int) config('session.lifetime', 120);
    }

    /**
     * The lower of PHP's upload and request limits in whole kilobytes, as bytes; older cores report only one.
     */
    public function maxUploadBytes(): int
    {
        $limit = core()->getMaxUploadSize();

        $kilobytes = is_int($limit) ? $limit : intdiv(UploadedFile::getMaxFilesize(), 1024);

        return $kilobytes * 1024;
    }

    /**
     * Cart option file key.
     */
    public function cartOptionFileKey(string $token): string
    {
        return 'bagistoapi:cart-option-file:'.$token;
    }

    /**
     * Stage.
     */
    public function stage(UploadedFile $file, int $productId, int $optionId, int|string $ownerId): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->extension() ?: 'bin'));
        $name = Str::random(40).'.'.$extension;
        $path = $file->storeAs(self::STAGE_DIR, $name, self::DISK);

        $token = Str::random(48);

        Cache::put($this->cartOptionFileKey($token), [
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'product_id' => $productId,
            'option_id' => $optionId,
            'owner_id' => (string) $ownerId,
        ], now()->addMinutes($this->ttlMinutes()));

        return [
            'token' => $token,
            'fileName' => $file->getClientOriginalName(),
        ];
    }

    /**
     * Resolve.
     */
    public function resolve(string $token): ?array
    {
        return Cache::get($this->cartOptionFileKey($token));
    }

    /**
     * Forget.
     */
    public function forget(string $token): void
    {
        Cache::forget($this->cartOptionFileKey($token));
    }

    /**
     * Delete staged.
     */
    public function deleteStaged(string $path): void
    {
        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /**
     * Staged uploaded file.
     */
    public function stagedUploadedFile(array $payload): UploadedFile
    {
        $absolute = Storage::disk(self::DISK)->path($payload['path']);

        return new UploadedFile($absolute, $payload['original_name'], $payload['mime'], null, true);
    }
}
