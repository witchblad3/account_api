<?php

namespace App\Services\UserAction\Dto;

use App\Http\Requests\UserAction\GetUserActionHistoryRequest;
use Spatie\LaravelData\Data;

class GetUserActionHistoryDto extends Data
{
    public int $userId;
    public int $perPage;

    public static function fromRequest(GetUserActionHistoryRequest $request): self
    {
        return self::from([
            'userId' => $request->user()->id,
            'perPage' => $request->getPerPage(),
        ]);
    }
}
