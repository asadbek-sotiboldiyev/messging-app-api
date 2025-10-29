<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $with_chat = data_get($this->additional, 'with_chat', false);
        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'chatId' => $this->chat->id,
            'message' => $this->message,
            'isViewed' => $this->is_viewed,
            'isEdited' => ($this->created_at != $this->updated_at),
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}
