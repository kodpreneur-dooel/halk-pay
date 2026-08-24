<?php

namespace Codepreneur\HalkPayGateway\Tests;

use Codepreneur\HalkPayGateway\Contracts\HashGenerator;
use Codepreneur\HalkPayGateway\Support\HashV3;

class ServiceProviderTest extends TestCase
{
    public function test_it_registers_package_config(): void
    {
        $this->assertTrue($this->app->bound('config'));
        $this->assertTrue($this->app['config']->has('halkpay'));
    }

    public function test_it_registers_the_hash_generator_contract(): void
    {
        $this->assertInstanceOf(HashV3::class, $this->app->make(HashGenerator::class));
    }
}
