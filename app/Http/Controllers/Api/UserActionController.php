<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAction\GetUserActionHistoryRequest;
use App\Http\Resources\UserActionResource;
use App\Services\UserAction\Actions\GetUserActionHistoryAction;
use App\Services\UserAction\Dto\GetUserActionHistoryDto;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserActionController extends Controller
{
    public function index(
        GetUserActionHistoryRequest $request,
        GetUserActionHistoryAction $action
    ): AnonymousResourceCollection {

        $dto = GetUserActionHistoryDto::fromRequest($request);
        $history = $action->handle($dto);

        return UserActionResource::collection($history);
    }
}
