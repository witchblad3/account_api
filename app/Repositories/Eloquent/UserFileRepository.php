<?php

namespace App\Repositories\Eloquent;

use App\Models\UserFile;
use App\Repositories\Contracts\UserFileRepositoryInterface;

class UserFileRepository implements UserFileRepositoryInterface
{
    public function create(array $data): UserFile
    {
        return UserFile::query()->create($data);
    }
}
