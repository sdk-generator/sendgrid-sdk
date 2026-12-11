<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Segment;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Segment\Summary> */
final class SummaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Segment\Summary::class;
}
