<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostService
{
    public function getAllPosts(): Collection;

    public function createPost(array $data): Post;

    public function getOnePost(Post $post): Post;

    public function updatePost(Post $post, array $data): Post;

    public function deletePost(Post $post): bool;
}
