<?php

use Laravel\Sanctum\Sanctum;
use App\Models\User;

beforeEach(function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user); 
});

test('test index resource', function () {
    $response = $this->getJson(route('api.posts.index'));

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'content',
                    'category_id',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

test('test store resource', function () {
    $data = [
        'title' => 'Test Post',
        'content' => 'This is a test post content.',
        'category_id' => 1,
    ];

    $response = $this->postJson(route('api.posts.store'), $data);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'post' => [
                'id',
                'title',
                'content',
                'category_id',
                'created_at',
                'updated_at',
            ],
        ]);
});