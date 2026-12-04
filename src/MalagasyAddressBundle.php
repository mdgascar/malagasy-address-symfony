<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle;

use Mdgascar\MalagasyAddressBundle\Doctrine\PlaceType;
use Mdgascar\MalagasyAddressBundle\Twig\MalagasyAddressTwigExtension;
use Mdgascar\MalagasyAddressBundle\Validator\MalagasyPlaceValidator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\Component\Validator\ConstraintValidator;
use Twig\Extension\AbstractExtension;

/**
 * Registers the `MalagasyPlace` validator with symfony/validator, the `mg_place` Twig filter with
 * twig/twig, and the `mg_place` Doctrine type when DoctrineBundle is enabled.
 */
final class MalagasyAddressBundle extends AbstractBundle
{
    private const string DOCTRINE = 'doctrine';

    /**
     * @param array<mixed> $config the processed config: the bundle has none
     */
    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        if (class_exists(ConstraintValidator::class)) {
            $configurator->services()->set(MalagasyPlaceValidator::class)->tag('validator.constraint_validator');
        }
        if (class_exists(AbstractExtension::class)) {
            $configurator->services()->set(MalagasyAddressTwigExtension::class)->tag('twig.extension');
        }
    }

    public function prependExtension(ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        if (!$container->hasExtension(self::DOCTRINE)) {
            return;
        }
        $container->prependExtensionConfig(self::DOCTRINE, ['dbal' => ['types' => [PlaceType::NAME => PlaceType::class]]]);
    }
}
