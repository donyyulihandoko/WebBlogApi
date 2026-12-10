<?php

use App\Repositories\AuthRepository;

test('test service container not null', function(){

    $repo = app(AuthRepository::class);
    $this->assertNotNull($repo);

});

test('test create data', function(){

    $repo = app(AuthRepository::class);

    $data = [
        'name' => 'user test',
        'email' => 'user@test.com',
        'password' => 'password'
    ];

    $repo->create($data);

    $this->assertDatabaseHas('users', [
        'name' => 'user test',
        'email' => 'user@test.com'
    ]);

});
