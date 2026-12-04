<?php

test('named about route resolves to /about', function () {
    expect(route('about', [], false))->toBe('/about');
    expect(parse_url(route('about'), PHP_URL_PATH))->toBe('/about');
});

test('GET /about returns HTTP 200 with student profile and project details', function () {
    $response = $this->get('/about');

    $response->assertStatus(200);
    $response->assertSee('John Michael M. Caila');
    $response->assertSee('BSCS (WEB 2)');
    $response->assertSee('caila-web2');
    $response->assertSee('Lesson 1.5');
    $response->assertDontSee('[SECTION]');
    $response->assertDontSee('[SECTION]', false);
});

test('GET /about displays live Laravel and PHP runtime information', function () {
    $response = $this->get('/about');

    $response->assertStatus(200);
    $response->assertSee(app()->version());
    $response->assertSee(PHP_VERSION);
});

test('GET /about displays the route overview entries', function () {
    $response = $this->get('/about');

    $response->assertStatus(200);
    $response->assertSee('/about');
    $response->assertSee('/up');
    $response->assertSee('GET');
});
