<?php

namespace App\Services\Profile\Actions;

use App\Models\User;
use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Profile\Dto\UpdateProfileDto;
use Illuminate\Support\Facades\DB;

readonly class UpdateProfileAction
{
    public function __construct(
        private UserRepositoryInterface       $userRepository,
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(UpdateProfileDto $dto): User
    {
        return DB::transaction(function () use ($dto) {
            $user = $this->userRepository->getByIdOrFail($dto->userId);

            $data = array_filter([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => $dto->password,
            ], static fn ($value) => $value !== null);

            if (empty($data)) {
                return $user;
            }

            $user = $this->userRepository->update($user, $data);

            $this->userActionRepository->create(
                userId: $user->id,
                action: 'profile_updated',
                description: 'Профиль пользователя обновлён',
                meta: [
                    'changed_fields' => array_keys($data),
                ],
            );

            return $user;
        });
    }
}
