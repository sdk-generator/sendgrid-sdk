<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc\StatsError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\StatsError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\StatsError\Response\ErrorsDTO::class;
}
