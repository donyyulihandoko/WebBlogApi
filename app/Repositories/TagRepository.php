<?php

namespace App\Repositories;

use App\Models\Tag;

interface TagRepository
{
    public function getAllTags();

    public function create(array $data): Tag;

    public function getTag(Tag $tag): Tag;

    public function update(Tag $tag, array $data): Tag;

    public function delete(Tag $tag): bool;
}
