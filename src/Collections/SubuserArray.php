<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Subuser> */
final class SubuserArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Subuser::class;
}
