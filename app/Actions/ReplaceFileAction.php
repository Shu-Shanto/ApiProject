<?php

namespace App\Actions;

use App\Services\FileService;
use Illuminate\Http\UploadedFile;

class ReplaceFileAction
{
    public function execute(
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