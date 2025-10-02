<?php declare(strict_types = 1);

namespace App\Tests\Core;

class CacheInitTest extends BaseCoreTest
{
    public function testCacheInitialization(): void
    {
        self::bootKernel();
        $container = self::getContainer();

        $cache = $container->get('cache.app');
        self::assertNotNull($cache, 'cache.app should not be null.');
        $cache->save($cache->getItem('test')->set('value'));

        $retrieved = $cache->getItem('test')->get();
        self::assertSame('value', $retrieved, 'Cache should store and retrieve values.');
    }
}
