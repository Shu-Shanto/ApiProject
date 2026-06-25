<?php

namespace App\Traits;

use App\Services\FileService;
use Illuminate\Http\UploadedFile;

trait HasFileUpload
{
    protected function uploadFile(
        UploadedFile $file,
        string $directory,
        string $disk = 'public'
    ): string {
        return app(FileService::class)
            ->upload($file, $directory, $disk);
    }

    protected function deleteFile(
        ?string $path,
        string $disk = 'public'
    ): bool {
        return app(FileService::class)
            ->delete($path, $disk);
    }

    protected function replaceFile(
        UploadedFile $file,
        ?string $oldPath,
        string $directory,
        string $disk = 'public'
    ): string {
        return app(FileService::class)
            ->replace(
                $file,
                $oldPath,
                $directory,
                $disk
            );
    }
}