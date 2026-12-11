<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\SuppressionGroup> */
final class SuppressionGroupArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\SuppressionGroup::class;
}
