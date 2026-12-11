<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Forbidden> */
final class ForbiddenArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Forbidden::class;
}
