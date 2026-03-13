<?php

namespace App\Repositories\Contracts;

use App\Models\UserFile;

interface UserFileRepositoryInterface
{
    public function create(array $data): UserFile;
}
