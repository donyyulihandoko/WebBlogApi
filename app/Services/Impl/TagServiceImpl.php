<?php

namespace App\Services\Impl;

use App\Models\Tag;
use App\Repositories\TagRepository;
use App\Services\TagService;
use Illuminate\Support\Str;
use Override;

class TagServiceImpl implements TagService
{
    public function __construct(private TagRepository $tagRepository)
    {
        //
    }

    #[Override]
    public function getAllTagsWithCountPost()
    {
        return $this->tagRepository->getAllTags();
    }

    #[Override]
    public function createTag(array $data): Tag
    {
        $data['slug'] ??= Str::slug($data['name']);
        $tag = $this->tagRepository->create($data);
        return $tag->load(['posts']);   
    }

    public function getTagWithCountPost(Tag $tag): Tag
    {
        return $this->tagRepository->getTag($tag);
    }

    #[Override]
    public function updateTag(Tag $tag, array $data): Tag
    {
        $data['slug'] ??= Str::slug($data['name']);
        $tag = $this->tagRepository->update($tag, $data);
        return $tag->load(['posts']);
    }

    #[Override]
    public function deleteTag(Tag $tag): bool
    {
       return $this->tagRepository->delete($tag);
    }
}
