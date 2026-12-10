<?php

use App\Services\AuthService;



test('test service container not null', function(){
    $service = app(AuthService::class);
    $this->assertNotNull($service);
});

test('test register new user', function() {
    $service = app(AuthService::class);
    $data = [
        'name' => 'user test',
        'email' => 'user@test.com',
        'password' => 'password',
    ];

    $service->registerNewUser($data);

    $this->assertDatabaseHas('users', [
        'name' => 'user test',
        'email' => 'user@test.com'
    ]);
});


test('test create api token', function() {
    $service = app(AuthService::class);
    
    $data = [
        'name' => 'user test',
        'email' => 'user@test.com',
        'password' => 'password',
    ];

    $user = $service->registerNewUser($data);

    $token = $service->createToken($user);

    $this->assertNotNull($token);
});