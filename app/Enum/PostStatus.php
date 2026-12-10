<?php

namespace App\Enum;

enum PostStatus :string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match($this){
            PostStatus::Draft => 'Draft',
            PostStatus::Published => 'Published',
            PostStatus::Archived => 'Archived',
        };
    }

    public function is_visible(): bool
    {
        return $this === PostStatus::Published;
    }

}
