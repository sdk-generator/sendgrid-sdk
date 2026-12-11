<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc\SendersError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\SendersError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\SendersError\Response\ErrorsDTO::class;
}
