<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Verified\Sender;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Verified\Sender\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Verified\Sender\Response::class;
}
