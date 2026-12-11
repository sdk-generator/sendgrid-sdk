<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\ScheduledSends\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ScheduledSends\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ScheduledSends\Error\Response\ErrorsDTO::class;
}
