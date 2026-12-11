<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Email\ValidationError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Email\ValidationError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Email\ValidationError\Response\ErrorsDTO::class;
}
