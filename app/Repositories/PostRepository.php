<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostRepository
{
    public function getPosts(): Collection;

    public function create(array $data): Post;

    public function getPost(Post $post): Post;

    public function update(Post $post, array $data):Post;

    public function delete(Post $post):bool;

}
