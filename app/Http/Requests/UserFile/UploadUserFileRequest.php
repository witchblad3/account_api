<?php

namespace App\Http\Requests\UserFile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class UploadUserFileRequest extends FormRequest
{
    private const FILE = 'file';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::FILE => [
                'required',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            self::FILE . '.required' => 'Поле file обязательно для заполнения',
            self::FILE . '.file' => 'Поле file должно быть файлом',
            self::FILE . '.max' => 'Размер файла не должен превышать 10 МБ',
            self::FILE . '.mimes' => 'Допустимые форматы файла: jpg, jpeg, png, pdf, doc, docx',
        ];
    }

    public function getFile(): UploadedFile
    {
        return $this->file(self::FILE);
    }
}
