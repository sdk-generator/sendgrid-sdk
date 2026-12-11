<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Verified\SendersError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Verified\SendersError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Verified\SendersError\Response\ErrorsDTO::class;
}
