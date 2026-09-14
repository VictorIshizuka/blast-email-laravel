<?php

use function Pest\Laravel\get;

test('testando tela de login', function () {
    $response = get('/login');

    $response->assertStatus(200);
});

it('should be at login page', function () {
    $response = get('/login');

    $response->assertOk();
});
