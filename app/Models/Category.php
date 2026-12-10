<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // #[Override]
    // public function getRouteKeyName(): string
    // {
    //     return 'slug';
    // }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
    

}
