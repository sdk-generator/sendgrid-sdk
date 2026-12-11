<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\IpsErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\IpsErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\IpsErrorResponse\ErrorsDTO::class;
}
