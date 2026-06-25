<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileService
{
    public function upload(
        UploadedFile $file,
        string $directory = 'uploads',
        string $disk = 'public'
    ): string {
        $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();

        return $file->storeAs(
            $directory,
            $fileName,
            $disk
        );
    }

    public function delete(
        ?string $path,
        string $disk = 'public'
    ): bool {

        if (!$path) {
            return false;
        }

        if (!Storage::disk($disk)->exists($path)) {
            return false;
        }

        return Storage::disk($disk)->delete($path);
    }

    public function replace(
        UploadedFile $file,
        ?string $oldPath,
        string $directory,
        string $disk = 'public'
    ): string {

        $newPath = $this->upload(
            $file,
            $directory,
            $disk
        );

        $this->delete(
            $oldPath,
            $disk
        );

        return $newPath;
    }
}