<?php

namespace App\Services\Impl;

use App\Models\Comment;
use App\Models\Post;
use App\Repositories\CommentRepository;
use App\Services\CommentService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Override;

class CommentServiceImpl implements CommentService
{
    public function __construct(private CommentRepository $commentRepository)
    {
        //
    }

    #[Override]
    public function getCommentByPost(Post $post): LengthAwarePaginator
    {
        return $this->commentRepository->getCommentByPost($post);
    }

    #[Override]
    public function createComment(Post $post, array $data): Comment
    {
        $data['user_id'] = Auth::user()->id;
        $comment = $this->commentRepository->create($post, $data);

        return $comment->load('user');
    }

    // #[Override]
    // public function updateComment(Comment $comment, array $data): Comment
    // {
    //     throw new \Exception('Not implemented');
    // }

    #[Override]
    public function deleteComment(Comment $comment): bool
    {
        return $this->commentRepository->delete($comment);
    }
}
