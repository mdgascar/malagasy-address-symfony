<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Tests;

use Mdgascar\MalagasyAddressBundle\Tests\App\TestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;

abstract class KernelTestCase extends TestCase
{
    private ?TestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
    }

    /**
     * Boots the test app and returns its test container, which exposes private services.
     */
    protected function boot(bool $withDoctrine = true): ContainerInterface
    {
        $this->kernel?->shutdown();
        $this->kernel = new TestKernel($withDoctrine);
        $this->kernel->boot();
        $container = $this->kernel->getContainer()->get('test.service_container');
        self::assertInstanceOf(ContainerInterface::class, $container);

        return $container;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    protected function service(ContainerInterface $container, string $id): object
    {
        $service = $container->get($id);
        self::assertInstanceOf($id, $service);

        return $service;
    }
}
