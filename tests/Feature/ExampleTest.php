<?php

it('returns a successful response', function () {
    $response = $this->get('/api/');

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'API is working'
    ]);
});

it('returns get-ride endpoint response', function () {
    $response = $this->get('/api/get-ride');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'ride_id',
        'status',
        'message'
    ]);
    $response->assertJson([
        'status' => 'available',
        'message' => 'Ride information retrieved successfully'
    ]);
});
