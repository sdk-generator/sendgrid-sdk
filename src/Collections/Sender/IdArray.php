<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Sender;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Sender\Id> */
final class IdArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Sender\Id::class;
}
