<?php

namespace App\Repositories\Impl;

use App\Models\Tag;
use App\Repositories\TagRepository;
use Override;

class TagRepositoryImpl implements TagRepository
{
    #[Override]
    public function getAllTags()
    {
        return Tag::withCount('posts')->get();
    }

    #[Override]
    public function create(array $data): Tag
    {
        return Tag::query()
            ->create($data);
    }

    #[Override]
    public function getTag(Tag $tag): Tag
    {
        return $tag->loadCount('posts');
    }

    #[Override]
    public function update(Tag $tag, array $data): Tag
    {
        $tag->update($data);
        return $tag->fresh();
    }

    #[Override]
    public function delete(Tag $tag): bool
    {
        return $tag->delete();
    }
}
