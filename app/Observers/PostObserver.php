<?php

namespace App\Observers;

use App\Enum\PostStatus;
use App\Models\Post;
use Illuminate\Support\Str;

use function Illuminate\Support\now;

class PostObserver
{
    
    public function creating(Post $post): void
    {
        if(empty($post->slug))
        {
            $post->slug = Str::slug($post->title);
        }
    }

   
    public function updating(Post $post): void
    {
        if($post->isDirty('title') && ! $post->isDirty('slug'))
        {
            $post->slug = Str::slug($post->title);
        }

        if($post->isDirty('status') && $post->status === PostStatus::Published && is_null($post->published_at))

        {
            $post->published_at = now();
        }
    }

}
