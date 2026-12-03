<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Validator;

use Mdgascar\MalagasyAddress\Places\Places;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

/**
 * Checks a `MalagasyPlace` constraint.
 */
final class MalagasyPlaceValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof MalagasyPlace) {
            throw new UnexpectedTypeException($constraint, MalagasyPlace::class);
        }
        if ($value === null || $value === '') {
            return;
        }
        $place = Places::tryFind($value);
        if ($place !== null && ($constraint->level === null || $place->level === $constraint->level)) {
            return;
        }
        $this->context->buildViolation($constraint->messageFor($constraint->level))
            ->setCode(MalagasyPlace::INVALID_ERROR)
            ->addViolation();
    }
}
