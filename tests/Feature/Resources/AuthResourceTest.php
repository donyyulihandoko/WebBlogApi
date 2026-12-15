<?php

use App\Models\User;

test('test register success', function(){
    $data = [
        'name' => 'user test',
        'email' => 'user@test.com',
        'password' => 'password',
        'password_confirmation' => 'password'
    ];

    $response = $this->postJson(route('api.register'), $data);

    $response->assertStatus(201)
        ->assertJsonFragment([
            'name' => 'user test',
            'email' => 'user@test.com'
        ]);
    
    $this->assertDatabaseHas('users', [
        'name' => 'user test',
        'email' => 'user@test.com'
    ]);
});

test('test register failed', function(){
    $data = [
        'name' => 'user test',
        'email' => 'user@test.com',
        'password' => 'password',
        'password_confirmation' => 'passw'
    ];

    $response = $this->postJson(route('api.register'), $data);

    $response->assertStatus(422);
        // ->assertJsonFragment([
        //     'message' => 'Register Failed'
        // ]);
    
    
});