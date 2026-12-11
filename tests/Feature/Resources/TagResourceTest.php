<?php

test('test index', function(){

    $response = $this->getJson(route('api.tags.index'));
    $response->assertStatus(200);

});
