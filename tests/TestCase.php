<?php

namespace Dwoodard\GHL\Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function getEnvironmentSetUp($app)
    {
        // Set up test configuration
        $app['config']->set('ghl.enabled', true);
        $app['config']->set('ghl.api_token', 'test-token');
        $app['config']->set('ghl.api_url', 'https://rest.gohighlevel.com');
        $app['config']->set('ghl.api_version', 'v1');
        $app['config']->set('ghl.cache.custom_fields', 86400);
    }
}
