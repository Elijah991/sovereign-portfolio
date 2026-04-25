<?php

use App\Models\SiteSetting;

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the portfolio hero shows site settings content', function () {
    $settings = SiteSetting::current();

    $response = $this->get('/');

    $response->assertSee($settings->hero_title, escape: false);
    $response->assertSee($settings->expertise_title, escape: false);
});
