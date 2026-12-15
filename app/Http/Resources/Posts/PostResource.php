<?php

namespace App\Http\Resources\Posts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Categories\CategoryResource;
use App\Http\Resources\Tags\TagResource;
use App\Http\Resources\Users\UserResource;
class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
            return [
           'id'             => $this->id,
           'title'          => $this->title,
           'slug'           => $this->slug,
           'excerpt'        => $this->excerpt,
           'body'           => $this->body,
           'cover_image'    => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
           'status'         => $this->status->value,
           'status_label'   => $this->status->label(),
           'is_published'   => $this->is_published,
           'published_at'   => $this->published_at?->toDateTimeString(),
           'created_at'     => $this->created_at->toDateTimeString(),
           'author'         => new UserResource($this->whenLoaded('user')),
           'category'       => new CategoryResource($this->whenLoaded('category')),
           'tags'           => TagResource::collection($this->whenLoaded('tags')),
           'comment_count'  => $this->whenCounted('comments')
        ];
    }
}
