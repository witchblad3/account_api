<?php

namespace App\Services\Profile\Actions;

use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

readonly class DeleteProfileAction
{
    public function __construct(
        private UserRepositoryInterface       $userRepository,
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(int $userId): void
    {
        DB::transaction(function () use ($userId) {
            $user = $this->userRepository->getByIdOrFail($userId);

            $this->userActionRepository->create(
                userId: $user->id,
                action: 'profile_deleted',
                description: 'Профиль пользователя удалён',
            );

            $this->userRepository->delete($user);
        });
    }
}
