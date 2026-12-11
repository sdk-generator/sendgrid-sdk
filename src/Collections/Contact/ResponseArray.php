<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contact;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Contact\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Contact\Response::class;
}
