<?php

namespace App\Services\Auth\Dto;

use App\Http\Requests\Auth\LoginUserRequest;
use Spatie\LaravelData\Data;

class LoginUserDto extends Data
{
    public string $email;
    public string $password;

    public static function fromRequest(LoginUserRequest $request): self
    {
        return self::from([
            'email' => $request->getEmail(),
            'password' => $request->getPassword(),
        ]);
    }
}
