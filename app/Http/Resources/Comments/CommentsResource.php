<?php

namespace App\Http\Resources\Comments;

use App\Http\Resources\Posts\PostResourse;
use App\Http\Resources\Users\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'body'          => $this->body,
            'created_at'    => $this->created_at->toDateTimeString(),
            'author'        => new UserResource($this->whenLoaded('user'))
        ]; 
    }
}
