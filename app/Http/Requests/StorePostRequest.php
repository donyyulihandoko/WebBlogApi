<?php

namespace App\Http\Requests;

use App\Enum\PostStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'         => ['required', 'min:5', 'max:500'],
            'excerpt'       => ['nullable', 'min:5', 'max:500'],
            'body'          => ['required', 'string'],
            'category_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'cover_image'   => ['nullable', 'image', 'max:2048'],
            'status'        => ['sometimes', new Enum(PostStatus::class)],
            'tags'          => ['nullable', 'array'],
            'tags.*'        => ['integer', 'exists:tags,id']
        ];
    }
}
