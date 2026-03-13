<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserFile\UploadUserFileRequest;
use App\Http\Resources\UserFileResource;
use App\Services\UserFile\Actions\UploadUserFileAction;
use App\Services\UserFile\Dto\UploadUserFileDto;

class UserFileController extends Controller
{
    public function store(
        UploadUserFileRequest $request,
        UploadUserFileAction $action
    ): UserFileResource {
        $dto = UploadUserFileDto::fromRequest($request);
        $file = $action->handle($dto);

        return new UserFileResource($file);
    }
}
