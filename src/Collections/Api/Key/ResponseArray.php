<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Api\Key;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Api\Key\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Api\Key\Response::class;
}
