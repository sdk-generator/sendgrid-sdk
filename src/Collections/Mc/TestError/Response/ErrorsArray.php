<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc\TestError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\TestError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\TestError\Response\ErrorsDTO::class;
}
