<?php

namespace App\Http\Requests\UserAction;

use Illuminate\Foundation\Http\FormRequest;

class GetUserActionHistoryRequest extends FormRequest
{
    private const PER_PAGE = 'per_page';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::PER_PAGE => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            self::PER_PAGE . '.integer' => 'Поле per_page должно быть числом',
            self::PER_PAGE . '.min' => 'Поле per_page должно быть не меньше 1',
            self::PER_PAGE . '.max' => 'Поле per_page не должно быть больше 100',
        ];
    }

    public function getPerPage(): int
    {
        return (int) $this->input(self::PER_PAGE, 15);
    }
}
