<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\EnforcedTlsErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\EnforcedTlsErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\EnforcedTlsErrorResponse\ErrorsDTO::class;
}
