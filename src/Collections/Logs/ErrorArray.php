<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Logs;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Logs\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Logs\Error::class;
}
