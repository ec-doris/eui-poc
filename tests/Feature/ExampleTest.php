<?php

test('the application root redirects to the eUI frontend', function () {
    $response = $this->get('/');

    $response->assertRedirect('/app/');
});
