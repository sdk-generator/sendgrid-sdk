<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Enums\AddressManagementItemsEnum> */
final class AddressManagementItemsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Enums\AddressManagementItemsEnum::class;
}
