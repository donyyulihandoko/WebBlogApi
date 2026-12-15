<?php

namespace App\Services\Impl;

use App\Models\Post;
use App\Repositories\PostRepository;
use App\Services\PostService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Override;

class PostServiceImpl implements PostService
{
    public function __construct(private PostRepository $postRepository)
    {
        //
    }

    #[Override]
    public function getAllPosts(): Collection
    {
        return $this->postRepository->getPosts();
    }

    #[Override]
    public function createPost(array $data): Post
    {
        // handle cover_image
        $data['cover_image'] = $this->handleImage($data['cover_image'] ?? null);
                
        $post = $this->postRepository->create($data);

        if(isset($data['tags'])){
            $post->tags()->sync($data['tags']);
        }

        return $post->load(['user', 'category', 'tags'])->loadCount('comments');
    }

    #[Override]
    public function getOnePost(Post $post): Post
    {
        return $this->postRepository->getPost($post);
    }


    #[Override]
    public function updatePost(Post $post, array $data): Post
    {
        // handle cover_image
        $data['cover_image'] = $this->handleImage($data['cover_image'] ?? null, $post->cover_image);

        // // handle tags
        if(array_key_exists('tags', $data)){
            $post->tags()->sync($data['tags']);
        }

        $updatePost = $this->postRepository->update($post ,$data);
        return $updatePost->load(['user', 'category', 'tags'])->loadCount('comments');
    }

    #[Override]
    public function deletePost(Post $post): bool
    {       
            $pathImage = $post->cover_image;
            $delete = $this->postRepository->delete($post);

            if ($pathImage && $delete) Storage::disk('public')->delete($pathImage);

            return (bool) $delete;
    }

    private function handleImage(?UploadedFile $uploaded, ?string $oldPath = null)
    {
        // no upload image
        if(! $uploaded)
        {
            return $oldPath;
        }

        // delete old image
        if($oldPath)
        {
            Storage::disk('public')->delete($oldPath);
        }

        // upload new image
        return $uploaded->store('post-images', 'public');

    }
}
