<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Validator;

use Mdgascar\MalagasyAddress\Places\Place;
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
        $message = match (true) {
            $place === null || ($constraint->level !== null && $place->level !== $constraint->level) => $constraint->messageFor($constraint->level),
            $constraint->within !== null && !self::isBelow($place, $constraint->within) => $constraint->withinMessage,
            default => null,
        };
        if ($message === null) {
            return;
        }
        $this->context->buildViolation($message)
            ->setCode(MalagasyPlace::INVALID_ERROR)
            ->addViolation();
    }

    private static function isBelow(Place $place, string $within): bool
    {
        $code = Places::find($within)->code;

        return \in_array($code, array_map(static fn(Place $parent): string => $parent->code, $place->parents), true);
    }
}
