<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $types = [
            '1' => 'personal'
        ];
        return [
            'id' => $this->id,
            'type' => $types[$this->type],
            'typeID' => $this->type,
            'user' => new UserResource($this->users()->where('users.id', '!=', $this->id)->first())
        ];
    }
}
