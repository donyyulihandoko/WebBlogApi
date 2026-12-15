<?php

namespace App\Repositories\Impl;

use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Override;

class PostRepositoryImpl implements PostRepository
{
    #[Override]
    public function getPosts():Collection
    {
        return Post::query()
            ->with(['user', 'category', 'tags'])
            ->withCount('comments')
            ->get();
    }

    #[Override]
    public function create(array $data):Post
    {
        /**
         * @var User
         */
        $user = Auth::user();
        return $user->posts()->create($data);
    }

    #[Override]
    public function getPost(Post $post): Post
    {
        return $post->load(['user', 'category', 'tags'])->loadCount('comments');
    }

    #[Override]
    public function update(Post $post, array $data): Post
    {
       $post->update($data);
       return $post->fresh();
    }

    #[Override]
    public function delete(Post $post):bool
    {
        return $post->delete();
    }
    
}
