<?php

namespace App\Repositories\Eloquent;

use App\Models\UserAction;
use App\Repositories\Contracts\UserActionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserActionRepository implements UserActionRepositoryInterface
{
    public function create(
        int $userId,
        string $action,
        ?string $description = null,
        array $meta = []
    ): UserAction {
        return UserAction::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'meta' => empty($meta) ? null : $meta,
        ]);
    }

    public function paginateByUserId(int $userId, int $perPage): LengthAwarePaginator
    {
        return UserAction::query()
            ->where('user_id', $userId)
            ->latest('id')
            ->paginate($perPage);
    }
}
