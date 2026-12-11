<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contactdb;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Contactdb\Segments> */
final class SegmentsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Contactdb\Segments::class;
}
