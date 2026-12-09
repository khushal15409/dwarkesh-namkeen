<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Catalogue images on the public disk (served from /storage via `php artisan storage:link`).
 * Old files are only deleted after the record pointing at the new one has been saved.
 */
class UploadedImages
{
    /** The image path to save: a new upload, null when "remove" is ticked, else the current path. */
    public function resolve(?string $current, ?UploadedFile $upload, bool $remove, string $folder): ?string
    {
        if ($upload) {
            $path = $upload->store($folder, 'public');
            if ($path === false) {
                throw new RuntimeException('The image could not be saved. Please try again.');
            }

            return $path;
        }

        return $remove ? null : $current;
    }

    /** Call after a successful save: removes the file that is no longer referenced. */
    public function discardReplaced(?string $old, ?string $new): void
    {
        if ($old && $old !== $new) {
            $this->delete($old);
        }
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
