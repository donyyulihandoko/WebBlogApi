<?php

use Laravel\Sanctum\Sanctum;
use App\Models\User;

beforeEach(function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user); 
});

test('test index', function(){

    $response = $this->getJson(route('api.tags.index'));
    $response->assertStatus(200);

});
