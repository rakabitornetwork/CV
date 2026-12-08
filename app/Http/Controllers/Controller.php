<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    /**
     * Store an uploaded file on the public disk, deleting the file it replaces.
     */
    protected function replaceUpload(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $this->deleteUpload($oldPath);

        return $file->store($directory, 'public');
    }

    /**
     * Delete a file from the public disk when it exists.
     */
    protected function deleteUpload(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
