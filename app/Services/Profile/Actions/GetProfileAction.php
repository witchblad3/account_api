<?php

namespace App\Services\Profile\Actions;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

readonly class GetProfileAction
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function handle(int $userId): User
    {
        return $this->userRepository->getByIdWithFilesOrFail($userId);
    }
}
