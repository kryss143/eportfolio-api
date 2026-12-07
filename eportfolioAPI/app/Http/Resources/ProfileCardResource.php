<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) ($this->_id ?? $this->id ?? ''),
            'status' => $this->status,
            'company' => $this->company,
            'techStack' => $this->techStack,
            'experienceYears' => $this->experienceYears,
        ];
    }
}
