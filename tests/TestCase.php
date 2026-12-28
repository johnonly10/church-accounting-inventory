<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Uploads of the tests go to a folder of their own, not to the pictures of the site.
        $this->app->usePublicPath(storage_path('framework/testing/public'));
        $this->withoutVite();
    }

    /**
     * Checked before RefreshDatabase starts: the tests empty the database, so they only run on one that is made for testing.
     */
    protected function setUpTraits()
    {
        $database = config('database.connections.' . config('database.default') . '.database');

        if (!str_ends_with((string) $database, '_test')) {
            throw new RuntimeException("The tests would empty the database \"{$database}\". Use one with a name that ends in _test.");
        }

        return parent::setUpTraits();
    }
}
