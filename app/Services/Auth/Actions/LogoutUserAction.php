<?php

namespace App\Services\Auth\Actions;

use App\Models\User;
use App\Repositories\Contracts\UserActionRepositoryInterface;

readonly class LogoutUserAction
{
    public function __construct(
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(User $user): void
    {
        $user->currentAccessToken()?->delete();

        $this->userActionRepository->create(
            userId: $user->id,
            action: 'logout',
            description: 'Пользователь вышел из системы',
        );
    }
}
