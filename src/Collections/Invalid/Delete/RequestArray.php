<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Invalid\Delete;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Invalid\Delete\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Invalid\Delete\Request::class;
}
