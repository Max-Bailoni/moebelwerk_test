<?php

namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

class BooleanToYesNoTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): mixed
    {
        return $value === 'Yes';
    }

    public function reverseTransform(mixed $value): mixed
    {

        if (!is_bool($value)) {
            throw new TransformationFailedException('Expected a boolean.');
        }
        return $value ? 'Yes' : 'No';
    }
}
