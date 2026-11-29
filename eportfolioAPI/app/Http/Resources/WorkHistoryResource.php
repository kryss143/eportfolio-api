<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date,
            'title' => $this->title,
            'org' => $this->org,
            'location' => $this->location,
            'bullets' => $this->bullets ?? [],
            'icon' => $this->icon,
            'orgIcon' => $this->orgIcon,
        ];
    }
}
