<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthTokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'token' => data_get($this->resource, 'token'),
            'token_type' => 'Bearer',
            'user' => new ProfileResource(data_get($this->resource, 'user')),
        ];
    }
}
