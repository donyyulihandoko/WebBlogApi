<?php

use App\Models\Category;
use Laravel\Sanctum\Sanctum;
use App\Models\User;

beforeEach(function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user); 
});

test('test index category success', function(){

    Category::factory(10)->create();

    $response = $this->get(route('api.categories.index'));

    $response
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'slug',
                    'description',
                    'created_at',
                    'updated_at',
                ],
            ],
        ])
        ->assertJsonCount(10, 'data');
});

test('show category success', function(){
    $category = Category::factory()->create();
    $response = $this->get(route('api.categories.show', $category));

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                // 'created_at' => $category->created_at,
                // 'updated_at' => $category->name,
            ]
        ]);
});

// test('show category not found', function(){
//     $response = $this->get(route('api.categories.show', 999));

//     $response->assertStatus(404)
//         ->assertJson([
//             'message' => 'Category not found',
//         ]);
// });

test('create category success', function(){
    $data = [
        'name' => 'Test Category',
        'slug' => 'test-category',
        'description' => 'This is a test category',
    ];

    $response = $this->post(route('api.categories.store'), $data);

    $response->assertStatus(201)
        ->assertJson([
            'data' => [
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
            ]
        ]);

    $this->assertDatabaseHas('categories', [
        'name' => $data['name'],
        'slug' => $data['slug'],
        'description' => $data['description'],
    ]);
});

// test('update category success', function(){
//     $category = Category::factory()->create();

//     $data = [
//         'name' => 'Updated Category',
//         'slug' => 'updated-category',
//         'description' => 'This is an updated category',
//     ];

//     $response = $this->put(route('api.categories.update', $category), $data);

//     $response->assertStatus(200)
//         ->assertJson([
//             'data' => [
//                 'id' => $category->id,
//                 'name' => $data['name'],
//                 'slug' => $data['slug'],
//                 'description' => $data['description'],
//             ]
//         ]);

//     $this->assertDatabaseHas('categories', [
//         'id' => $category->id,
//         'name' => $data['name'],
//         'slug' => $data['slug'],
//         'description' => $data['description'],
//     ]);
// });


test('delete category success', function(){
    $category = Category::factory()->create();

    $response = $this->delete(route('api.categories.destroy', $category));

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'Category deleted successfully',
        ]);

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

test('update category not found', function(){
    $data = [
        'name' => 'Updated Category',
        'slug' => 'updated-category',
        'description' => 'This is an updated category',
    ];

    $response = $this->put(route('api.categories.update', 999), $data);

    $response->assertStatus(404)
        ->assertJson([
            'errors' => [
                'message' => [
                    'not found'
                ]
            ]
        ]);
});

// test('delete category not found', function(){
//     $response = $this->delete(route('api.categories.destroy', 999));

//     $response->assertStatus(404)
//         ->assertJson([
//             'message' => 'Category not found',
//         ]);
// });

