<?php

namespace App\Repositories\Contracts;

use App\Models\UserAction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserActionRepositoryInterface
{
    public function create(
        int $userId,
        string $action,
        ?string $description = null,
        array $meta = []
    ): UserAction;

    public function paginateByUserId(int $userId, int $perPage): LengthAwarePaginator;
}
