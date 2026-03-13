<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    private const NAME = 'name';
    private const EMAIL = 'email';
    private const PASSWORD = 'password';

    protected function prepareForValidation(): void
    {
        $this->merge([
            self::NAME => trim((string) $this->input(self::NAME)),
            self::EMAIL => mb_strtolower((string) $this->input(self::EMAIL)),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::NAME => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            self::EMAIL => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            self::PASSWORD => [
                'required',
                'string',
                'min:6',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            self::NAME . '.required' => 'Поле name обязательно для заполнения',
            self::NAME . '.string' => 'Поле name должно быть строкой',
            self::NAME . '.min' => 'Поле name должно содержать минимум 2 символа',
            self::NAME . '.max' => 'Поле name не должно превышать 255 символов',

            self::EMAIL . '.required' => 'Поле email обязательно для заполнения',
            self::EMAIL . '.email' => 'Поле email должно быть корректным email-адресом',
            self::EMAIL . '.max' => 'Поле email не должно превышать 255 символов',
            self::EMAIL . '.unique' => 'Пользователь с таким email уже существует',

            self::PASSWORD . '.required' => 'Поле password обязательно для заполнения',
            self::PASSWORD . '.string' => 'Поле password должно быть строкой',
            self::PASSWORD . '.min' => 'Поле password должно содержать минимум 6 символов',
            self::PASSWORD . '.max' => 'Поле password не должно превышать 255 символов',
        ];
    }

    public function getName(): string
    {
        return $this->input(self::NAME);
    }

    public function getEmail(): string
    {
        return $this->input(self::EMAIL);
    }

    public function getPassword(): string
    {
        return $this->input(self::PASSWORD);
    }
}
