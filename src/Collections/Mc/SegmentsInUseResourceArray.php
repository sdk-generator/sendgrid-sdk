<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\SegmentsInUseResource> */
final class SegmentsInUseResourceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\SegmentsInUseResource::class;
}
