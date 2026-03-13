<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Http\Resources\AuthTokenResource;
use App\Models\User;
use App\Services\Auth\Actions\LoginUserAction;
use App\Services\Auth\Actions\LogoutUserAction;
use App\Services\Auth\Actions\RegisterUserAction;
use App\Services\Auth\Dto\LoginUserDto;
use App\Services\Auth\Dto\RegisterUserDto;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function register(
        RegisterUserRequest $request,
        RegisterUserAction $action
    ): AuthTokenResource {

        $dto = RegisterUserDto::fromRequest($request);
        $result = $action->handle($dto);

        return new AuthTokenResource($result);
    }

    public function login(
        LoginUserRequest $request,
        LoginUserAction $action
    ): AuthTokenResource {

        $dto = LoginUserDto::fromRequest($request);
        $result = $action->handle($dto);

        return new AuthTokenResource($result);
    }

    public function logout(
        LogoutUserAction $action
    ): Response {

        /** @var User $user */
        $user = auth()->user();
        $action->handle($user);

        return response()->noContent();
    }
}
