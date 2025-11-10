<?php

it('returns a successful response', function () {
    $response = $this->get('/api/');

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'API is working'
    ]);
});

it('returns health endpoint response', function () {
    $response = $this->get('/api/health');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'status',
        'timestamp',
        'uptime'
    ]);
    $response->assertJson([
        'status' => 'healthy',
        'uptime' => 'operational'
    ]);
});
