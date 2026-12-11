<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Enums\ItemsEnum> */
final class ItemsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Enums\ItemsEnum::class;
}
