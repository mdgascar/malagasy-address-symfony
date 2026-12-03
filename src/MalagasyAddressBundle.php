<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle;

use Mdgascar\MalagasyAddressBundle\Validator\MalagasyPlaceValidator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Registers the `MalagasyPlace` validator when symfony/validator is installed.
 */
final class MalagasyAddressBundle extends AbstractBundle
{
    /**
     * @param array<mixed> $config the processed config: the bundle has none
     */
    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        if (class_exists(ConstraintValidator::class)) {
            $configurator->services()->set(MalagasyPlaceValidator::class)->tag('validator.constraint_validator');
        }
    }
}
