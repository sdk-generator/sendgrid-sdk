<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Sender> */
final class SenderArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Sender::class;
}
