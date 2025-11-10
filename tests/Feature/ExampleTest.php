<?php

it('returns a successful response', function () {
    $response = $this->get('/api/');

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'API is working'
    ]);
});
