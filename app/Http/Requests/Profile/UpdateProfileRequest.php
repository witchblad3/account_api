<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    private const NAME = 'name';
    private const EMAIL = 'email';
    private const PASSWORD = 'password';

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has(self::NAME)) {
            $data[self::NAME] = trim((string) $this->input(self::NAME));
        }

        if ($this->has(self::EMAIL)) {
            $data[self::EMAIL] = mb_strtolower((string) $this->input(self::EMAIL));
        }

        if (!empty($data)) {
            $this->merge($data);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::NAME => [
                'sometimes',
                'string',
                'min:2',
                'max:255',
            ],
            self::EMAIL => [
                'sometimes',
                'email',
                'max:255',
                'unique:users,email,' . $this->user()->id,
            ],
            self::PASSWORD => [
                'sometimes',
                'string',
                'min:6',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            self::NAME . '.string' => 'Поле name должно быть строкой',
            self::NAME . '.min' => 'Поле name должно содержать минимум 2 символа',
            self::NAME . '.max' => 'Поле name не должно превышать 255 символов',

            self::EMAIL . '.email' => 'Поле email должно быть корректным email-адресом',
            self::EMAIL . '.max' => 'Поле email не должно превышать 255 символов',
            self::EMAIL . '.unique' => 'Пользователь с таким email уже существует',

            self::PASSWORD . '.string' => 'Поле password должно быть строкой',
            self::PASSWORD . '.min' => 'Поле password должно содержать минимум 6 символов',
            self::PASSWORD . '.max' => 'Поле password не должно превышать 255 символов',
        ];
    }

    public function getName(): ?string
    {
        return $this->has(self::NAME) ? $this->input(self::NAME) : null;
    }

    public function getEmail(): ?string
    {
        return $this->has(self::EMAIL) ? $this->input(self::EMAIL) : null;
    }

    public function getPassword(): ?string
    {
        return $this->has(self::PASSWORD) ? $this->input(self::PASSWORD) : null;
    }
}
