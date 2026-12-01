<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits()
    {
        // Tests wipe the database, so refuse to run against anything but a test one.
        $database = (string) config('database.connections.'.config('database.default').'.database');

        if (!str_ends_with($database, '_test')) {
            throw new \RuntimeException("Refusing to run tests against database '{$database}'.");
        }

        return parent::setUpTraits();
    }
}
