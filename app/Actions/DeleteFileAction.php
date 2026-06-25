<?php

namespace App\Actions;

use App\Services\FileService;

class DeleteFileAction
{
    public function execute(
        ?string $path,
        string $disk = 'public'
    ): bool {
        return app(FileService::class)
            ->delete($path, $disk);
    }
}