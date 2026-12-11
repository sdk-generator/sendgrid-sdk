<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Subusers\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Subusers\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Subusers\Error\Response\ErrorsDTO::class;
}
