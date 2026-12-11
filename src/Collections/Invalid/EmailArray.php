<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Invalid;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Invalid\Email> */
final class EmailArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Invalid\Email::class;
}
