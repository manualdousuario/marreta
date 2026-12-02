<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\UrlGuard;

it('allows article slugs that merely contain a keyword', function (string $url) {
    expect((new UrlGuard)->isRestrictedUrl($url))->toBeFalse();
})->with([
    'https://example.com/news/city-passes-new-subscriptions-rule',
    'https://example.com/politics/new-administration-policy',
    'https://example.com/books/author-interview',
    'https://example.com/opinion/accountability-report',
    'https://example.com/culture/remember-the-90s',
    'https://example.com/2026/11/the-best-premium-phones-of-the-year',
]);

it('blocks login, account and payment pages', function (string $url) {
    expect((new UrlGuard)->isRestrictedUrl($url))->toBeTrue();
})->with([
    'https://example.com/login',
    'https://example.com/login.php',
    'https://accounts.google.com/x',
    'https://example.com/subscribe/',
    'https://example.com/?page=checkout',
    'https://example.com/?next=%2Flogin',
    'https://example.com/login;jsessionid=abc',
    'https://example.com/wp-login.php',
    'https://example.com/wp-admin/',
    'https://example.com/my-account',
    'https://example.com/user_profile',
    'https://example.com/members/area',
    'https://example.com/sign-in',
    'https://example.com/user/forgot-password',
    'https://EXAMPLE.com/LOGIN',
]);
