<?php

namespace App\Repositories\Impl;

use App\Models\Comment;
use App\Models\Post;
use App\Repositories\CommentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class CommentRepositoryImpl implements CommentRepository
{

    #[Override]
    public function getCommentByPost(Post $post): LengthAwarePaginator
    {
        return $post->comments()->with('user')->paginate(10);
    }

    #[Override]
    public function create(Post $post, array $data): Comment
    {
        return $post->comments()->create($data);
    }

    // #[Override]
    // public function update(Comment $comment, array $data): Comment
    // {
    //     $comment->update($data);
    //     return $comment->fresh();
    // }

    #[Override]
    public function delete(Comment $comment): bool
    {
        return $comment->delete();
    }

    
}
