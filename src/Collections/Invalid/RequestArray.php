<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Invalid;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Invalid\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Invalid\Request::class;
}
