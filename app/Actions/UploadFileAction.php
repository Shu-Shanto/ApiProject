<?php

namespace App\Actions;

use App\Services\FileService;
use Illuminate\Http\UploadedFile;

class UploadFileAction
{
    public function execute(
        UploadedFile $file,
        string $directory,
        string $disk = 'public'
    ): string {
        return app(FileService::class)
            ->upload($file, $directory, $disk);
    }
}