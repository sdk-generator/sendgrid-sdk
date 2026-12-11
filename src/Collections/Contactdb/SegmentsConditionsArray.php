<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contactdb;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Contactdb\SegmentsConditions> */
final class SegmentsConditionsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Contactdb\SegmentsConditions::class;
}
