<?php

namespace App\Services;

use App\Models\Tag;

interface TagService
{
    public function getAllTagsWithCountPost();

    public function createTag(array $data): Tag;

    public function getTagWithCountPost(Tag $tag): Tag;

    public function updateTag(Tag $tag, array $data): Tag;

    public function deleteTag(Tag $tag): bool;
}
