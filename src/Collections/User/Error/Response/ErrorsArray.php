<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\User\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\User\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\User\Error\Response\ErrorsDTO::class;
}
