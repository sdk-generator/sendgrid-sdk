<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\RecipientsDataErasure;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\RecipientsDataErasure\ErrorV1> */
final class ErrorV1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\RecipientsDataErasure\ErrorV1::class;
}
