<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mail\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mail\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mail\Error\Response\ErrorsDTO::class;
}
