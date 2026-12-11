<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\InternalError> */
final class InternalErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\InternalError::class;
}
