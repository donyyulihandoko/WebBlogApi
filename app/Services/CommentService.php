<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;

interface CommentService
{
    public function getCommentByPost(Post $post): LengthAwarePaginator;

    public function createComment(Post $post, array $data): Comment;

    // public function updateComment(Comment $comment, array $data): Comment;

    public function deleteComment(Comment $comment): bool;

}
