<?php

use function Pest\Laravel\get;

it('returns a successful response', function () {
    login();

    $response = get('/');

    $response->assertStatus(200);
});
