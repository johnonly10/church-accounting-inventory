<?php

it('has one h1 on every public page', function (string $page) {
    $html = $this->get($page)->assertOk()->getContent();

    expect(preg_match_all('/<h1[\s>]/', $html))->toBe(1);
})->with(['/', '/about', '/contact', '/events', '/pepsol', '/search', '/login']);

it('gives phones a main heading too', function () {
    $this->get('/')->assertSee('role="heading" aria-level="1" id="hm-hero-title"', false);
});

it('tells search engines the phone number when it is set', function () {
    config(['church.phone' => null]);
    $this->get('/')->assertDontSee('"telephone"', false);

    config(['church.phone' => '+63 900 000 0000']);
    $this->get('/')->assertSee('"telephone":"+63 900 000 0000"', false)->assertSee('tel:+639000000000', false);
});
