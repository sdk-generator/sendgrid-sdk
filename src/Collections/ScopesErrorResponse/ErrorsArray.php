<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\ScopesErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ScopesErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ScopesErrorResponse\ErrorsDTO::class;
}
