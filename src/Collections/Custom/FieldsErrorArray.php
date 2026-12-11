<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Custom\FieldsError> */
final class FieldsErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Custom\FieldsError::class;
}
