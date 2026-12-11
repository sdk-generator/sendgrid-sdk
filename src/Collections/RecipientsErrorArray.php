<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\RecipientsError> */
final class RecipientsErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\RecipientsError::class;
}
