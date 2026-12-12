<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isRead = $this->read_at !== null;
        return [
            'id' => $this->id,
            'data' => $this->data,
            'is_read' => $isRead,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
        ];
    }
}
