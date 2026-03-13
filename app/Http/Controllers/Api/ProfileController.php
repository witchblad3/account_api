<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Services\Profile\Actions\DeleteProfileAction;
use App\Services\Profile\Actions\GetProfileAction;
use App\Services\Profile\Actions\UpdateProfileAction;
use App\Services\Profile\Dto\UpdateProfileDto;
use Illuminate\Http\Response;

class ProfileController extends Controller
{
    public function show(GetProfileAction $action): ProfileResource
    {
        $user = $action->handle(auth()->id());
        return new ProfileResource($user);
    }

    public function update(
        UpdateProfileRequest $request,
        UpdateProfileAction $action
    ): ProfileResource {

        $dto = UpdateProfileDto::fromRequest($request);
        $user = $action->handle($dto);

        return new ProfileResource($user);
    }

    public function destroy(
        DeleteProfileAction $action
    ): Response {

        $action->handle(auth()->id());

        return response()->noContent();
    }
}
