<?php

namespace App\Services\UserFile\Actions;

use App\Models\UserFile;
use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Repositories\Contracts\UserFileRepositoryInterface;
use App\Services\UserFile\Dto\UploadUserFileDto;
use Illuminate\Support\Facades\Storage;

readonly class UploadUserFileAction
{
    public function __construct(
        private UserFileRepositoryInterface   $userFileRepository,
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(UploadUserFileDto $dto): UserFile
    {
        $path = Storage::disk('public')->putFile(
            'user-files/' . $dto->userId,
            $dto->file
        );

        $file = $this->userFileRepository->create([
            'user_id' => $dto->userId,
            'original_name' => $dto->file->getClientOriginalName(),
            'file_name' => basename($path),
            'path' => $path,
            'mime_type' => $dto->file->getMimeType(),
            'size' => $dto->file->getSize(),
        ]);

        $this->userActionRepository->create(
            userId: $dto->userId,
            action: 'file_uploaded',
            description: 'Пользователь загрузил файл',
            meta: [
                'file_id' => $file->id,
                'original_name' => $file->original_name,
            ],
        );

        return $file;
    }
}
