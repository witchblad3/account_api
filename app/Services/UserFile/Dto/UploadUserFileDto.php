<?php

namespace App\Services\UserFile\Dto;

use App\Http\Requests\UserFile\UploadUserFileRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class UploadUserFileDto extends Data
{
    public int $userId;
    public UploadedFile $file;

    public static function fromRequest(UploadUserFileRequest $request): self
    {
        return self::from([
            'userId' => $request->user()->id,
            'file' => $request->getFile(),
        ]);
    }
}
