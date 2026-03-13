<?php

namespace App\Services\Auth\Actions;

use App\Repositories\Contracts\UserActionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Auth\Dto\LoginUserDto;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

readonly class LoginUserAction
{
    public function __construct(
        private UserRepositoryInterface       $userRepository,
        private UserActionRepositoryInterface $userActionRepository,
    ) {
    }

    public function handle(LoginUserDto $dto): array
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Неверный email или пароль.'],
            ]);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        $this->userActionRepository->create(
            userId: $user->id,
            action: 'login',
            description: 'Пользователь вошел в систему',
        );

        return [
            'token' => $token,
            'user' => $user,
        ];
    }
}
