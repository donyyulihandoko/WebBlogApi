<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface CommentRepository
{
    public function getCommentByPost(Post $post): LengthAwarePaginator;

    public function create(Post $post, array $data): Comment;

    // public function update(Comment $comment, array $data): Comment;

    public function delete(Comment $comment): bool;
}
