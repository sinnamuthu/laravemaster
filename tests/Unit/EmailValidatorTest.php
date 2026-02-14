<?php

use App\Services\EmailValidator;

test('accepts valid email', function () {

    $validator = new EmailValidator();

    expect($validator->isValid('test@gmail.com'))->toBeTrue();
});

test('rejects invalid email without @', function () {

    $validator = new EmailValidator();

    expect($validator->isValid('testgmail.com'))->toBeFalse();
});

test('rejects invalid email without domain', function () {

    $validator = new EmailValidator();

    expect($validator->isValid('test@'))->toBeFalse();
});

test('rejects completely wrong string', function () {

    $validator = new EmailValidator();

    expect($validator->isValid('hello123'))->toBeFalse();
});
