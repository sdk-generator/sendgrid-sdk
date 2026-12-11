<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contact;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Contact\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Contact\Request::class;
}
