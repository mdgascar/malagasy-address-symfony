<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Tests\App;

use Mdgascar\MalagasyAddressBundle\MalagasyAddressBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;

/**
 * A small app with the bundle and the validator.
 */
final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    private const string ENVIRONMENT = 'test';

    public function __construct()
    {
        parent::__construct(self::ENVIRONMENT, true);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new MalagasyAddressBundle();
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir() . '/malagasy-address-symfony';
    }

    public function getLogDir(): string
    {
        return $this->getCacheDir() . '/log';
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'test' => true,
            'secret' => 'test',
            'http_method_override' => false,
            'validation' => ['enabled' => true],
            'translator' => ['enabled' => true, 'fallbacks' => ['en']],
        ]);
        $container->extension('twig', ['strict_variables' => true]);
    }
}
