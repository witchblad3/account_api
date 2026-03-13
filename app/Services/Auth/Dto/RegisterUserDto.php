<?php

namespace App\Services\Auth\Dto;

use App\Http\Requests\Auth\RegisterUserRequest;
use Spatie\LaravelData\Data;

class RegisterUserDto extends Data
{
    public string $name;
    public string $email;
    public string $password;

    public static function fromRequest(RegisterUserRequest $request): self
    {
        return self::from([
            'name' => $request->getName(),
            'email' => $request->getEmail(),
            'password' => $request->getPassword(),
        ]);
    }
}
