<?php

namespace CornellCustomDev\LaravelStarterKit\GraphMailer\Tests;

use CornellCustomDev\LaravelStarterKit\GraphMailer\GraphMailerServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            GraphMailerServiceProvider::class,
        ];
    }
}
