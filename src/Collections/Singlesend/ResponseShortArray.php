<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Singlesend;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Singlesend\ResponseShort> */
final class ResponseShortArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Singlesend\ResponseShort::class;
}
