<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->publicPath = storage_path('framework/testing/public-'.uniqid());
    File::ensureDirectoryExists($this->publicPath.'/app');
    $this->app->usePublicPath($this->publicPath);
});

afterEach(function () {
    File::deleteDirectory($this->publicPath);
});

it('serves the eui shell for client-side routes', function (string $uri) {
    File::put($this->publicPath.'/app/index.html', '<app-root></app-root>');

    $response = $this->get($uri);

    $response->assertOk();
    expect($response->baseResponse->getFile()->getContent())->toContain('<app-root>');
})->with([
    'app root' => '/app',
    'deep link' => '/app/screen/countries',
]);

it('explains how to build the frontend when it is missing', function () {
    $this->get('/app/screen/countries')
        ->assertStatus(503);
});
