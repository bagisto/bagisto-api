<?php

namespace Webkul\BagistoApi\State\Concerns;

use Illuminate\Http\UploadedFile;
use Webkul\BagistoApi\Exception\InvalidInputException;

trait ReadsReturnImages
{
    /**
     * Uploaded return images as the `images.N` list core reads, checked against the configured mime types.
     *
     * @return array<int, UploadedFile>
     */
    protected function returnImagesFromRequest(): array
    {
        $this->normaliseSingleReturnImage();

        if (! request()->hasFile('images')) {
            return [];
        }

        $images = array_values(array_filter((array) request()->file('images')));

        $this->validateReturnImageTypes($images);

        return $images;
    }

    /**
     * Decode base64 return images, with or without a data URI prefix, and check their real mime types.
     *
     * @param  array<mixed>  $encodedImages
     * @return array<int, UploadedFile>
     */
    protected function returnImagesFromBase64(array $encodedImages): array
    {
        $images = [];

        foreach (array_values($encodedImages) as $index => $encoded) {
            $payload = is_string($encoded)
                ? preg_replace('#^data:[^;,]+;base64,#', '', $encoded)
                : '';

            $binary = base64_decode($payload, true);

            if (
                $binary === false
                || $binary === ''
            ) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.upload.invalid-base64'), 422);
            }

            $path = tempnam(sys_get_temp_dir(), 'return-image-');

            file_put_contents($path, $binary);

            $images[] = new UploadedFile($path, 'return-image-'.$index, null, null, true);
        }

        $this->validateReturnImageTypes($images);

        return $images;
    }

    /**
     * Reject a file whose mime type the return settings do not allow.
     *
     * @param  array<int, UploadedFile>  $images
     */
    protected function validateReturnImageTypes(array $images): void
    {
        $allowed = array_filter(array_map(
            'trim',
            explode(',', (string) core()->getConfigData('sales.rma.setting.allowed_file_extension'))
        ));

        foreach ($images as $image) {
            if (
                ! empty($allowed)
                && ! in_array($image->getMimeType(), $allowed, true)
            ) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.return.invalid-image'), 422);
            }
        }
    }

    /**
     * Wrap a lone `images` file into a list, since core's image upload only reads `images.N`.
     */
    protected function normaliseSingleReturnImage(): void
    {
        $files = request()->files;

        $image = $files->get('images');

        if (
            $image === null
            || is_array($image)
        ) {
            return;
        }

        $files->set('images', [$image]);
    }
}
