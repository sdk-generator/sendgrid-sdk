<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Api;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Api\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Api\Error::class;
}
