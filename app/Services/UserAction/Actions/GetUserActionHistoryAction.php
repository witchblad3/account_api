<?php

namespace App\Services\UserAction\Actions;

use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Services\UserAction\Dto\GetUserActionHistoryDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class GetUserActionHistoryAction
{
    public function __construct(
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(GetUserActionHistoryDto $dto): LengthAwarePaginator
    {
        return $this->userActionRepository->paginateByUserId(
            userId: $dto->userId,
            perPage: $dto->perPage,
        );
    }
}
