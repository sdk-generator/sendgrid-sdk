<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\SuppressionsErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\SuppressionsErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\SuppressionsErrorResponse\ErrorsDTO::class;
}
