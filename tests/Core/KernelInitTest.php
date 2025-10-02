<?php declare(strict_types = 1);

namespace App\Tests\Core;

class KernelInitTest extends BaseCoreTest
{
    public function testKernelBoot(): void
    {
        $kernel = self::bootKernel();

        self::assertTrue(static::$booted);
        self::assertSame('test', $kernel->getEnvironment());

        $container = $kernel->getContainer();

        self::assertTrue($container->has('router'), 'Kernel should have router service');
        self::assertTrue($container->has('doctrine'), 'Kernel should have doctrine service');
        #$this->assertTrue($container->has('logger'), 'Kernel should have logger service');

        $doctrine = $container->get('doctrine');
        self::assertNotNull($doctrine->getManager(), 'Doctrine manager should not be null');

        $router = $container->get('router');
        self::assertNotNull($router, 'Router should be initialized.');
        self::assertNotEmpty($router->getRouteCollection()->all(), 'Router should have routes loaded.');

        self::assertTrue($container->hasParameter('kernel.project_dir'), 'Kernel project directory parameter should exist.');
        self::assertDirectoryExists($container->getParameter('kernel.project_dir'), 'Kernel project directory should exist.');

        $cacheApp = $container->get('cache.system');
        self::assertNotNull($cacheApp, 'Cache system should be initialized.');
    }
}
