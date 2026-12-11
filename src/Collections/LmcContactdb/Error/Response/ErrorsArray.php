<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\LmcContactdb\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\LmcContactdb\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\LmcContactdb\Error\Response\ErrorsDTO::class;
}
