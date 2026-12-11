<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contactdb;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Contactdb\CustomFieldIdValue> */
final class CustomFieldIdValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Contactdb\CustomFieldIdValue::class;
}
