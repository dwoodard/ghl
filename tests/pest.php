<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that is the PHPUnit\Framework\TestCase class. Of course, you may
| need to bind a different test case.
|
*/

uses()
    ->beforeEach(function () {
        // Publish the config so tests can use it
        if (!file_exists(config_path('ghl.php'))) {
            copy(
                __DIR__ . '/../config/ghl.php',
                config_path('ghl.php')
            );
        }
    })
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "macros" that can be used to assert different
| things. Of course, you may extend the macro list as needed.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box with functions like `test()` and `expect()`,
| this file is where you may define additional functions that you find useful in your tests.
|
*/
