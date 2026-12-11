<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Api\KeyScopes;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Api\KeyScopes\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Api\KeyScopes\Response::class;
}
