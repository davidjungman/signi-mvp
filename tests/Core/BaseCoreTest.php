<?php declare(strict_types = 1);

namespace App\Tests\Core;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

abstract class BaseCoreTest extends KernelTestCase
{
    protected EntityManagerInterface|null $entityManager;

    protected function setUp(): void
    {
        self::ensureKernelShutdown();

        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
    }

    protected function tearDown(): void
    {
        if ($this->entityManager) {
            $this->entityManager->clear();
            $this->entityManager = null;
        }

        self::ensureKernelShutdown();
    }
}
