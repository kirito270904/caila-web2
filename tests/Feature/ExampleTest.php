<?php

test('the application returns a successful response and renders the Laravel welcome page', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee("Let's get started", false);
    $response->assertSee('Documentation');
});
