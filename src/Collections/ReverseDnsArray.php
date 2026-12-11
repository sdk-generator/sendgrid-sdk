<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ReverseDns> */
final class ReverseDnsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ReverseDns::class;
}
