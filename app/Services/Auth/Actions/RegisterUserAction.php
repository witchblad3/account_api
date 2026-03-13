<?php

namespace App\Services\Auth\Actions;

use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Auth\Dto\RegisterUserDto;
use Illuminate\Support\Facades\DB;

readonly class RegisterUserAction
{
    public function __construct(
        private UserRepositoryInterface       $userRepository,
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(RegisterUserDto $dto): array
    {
        return DB::transaction(function () use ($dto) {
            $user = $this->userRepository->create([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => $dto->password,
            ]);

            $this->userActionRepository->create(
                userId: $user->id,
                action: 'registered',
                description: 'Пользователь зарегистрировался',
            );

            $token = $user->createToken('mobile-app')->plainTextToken;

            return [
                'token' => $token,
                'user' => $user,
            ];
        });
    }
}
