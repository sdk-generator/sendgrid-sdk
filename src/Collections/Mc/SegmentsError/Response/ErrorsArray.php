<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc\SegmentsError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\SegmentsError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\SegmentsError\Response\ErrorsDTO::class;
}
