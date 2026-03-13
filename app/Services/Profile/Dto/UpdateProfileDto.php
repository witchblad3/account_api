<?php

namespace App\Services\Profile\Dto;

use App\Http\Requests\Profile\UpdateProfileRequest;
use Spatie\LaravelData\Data;

class UpdateProfileDto extends Data
{
    public int $userId;
    public ?string $name;
    public ?string $email;
    public ?string $password;

    public static function fromRequest(UpdateProfileRequest $request): self
    {
        return self::from([
            'userId' => $request->user()->id,
            'name' => $request->getName(),
            'email' => $request->getEmail(),
            'password' => $request->getPassword(),
        ]);
    }
}
