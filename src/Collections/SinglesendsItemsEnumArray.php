<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Enums\SinglesendsItemsEnum> */
final class SinglesendsItemsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Enums\SinglesendsItemsEnum::class;
}
