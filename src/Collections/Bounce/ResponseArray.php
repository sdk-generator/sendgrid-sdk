<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Bounce;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Bounce\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Bounce\Response::class;
}
