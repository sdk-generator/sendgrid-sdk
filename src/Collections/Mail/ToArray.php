<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mail;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mail\To> */
final class ToArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mail\To::class;
}
