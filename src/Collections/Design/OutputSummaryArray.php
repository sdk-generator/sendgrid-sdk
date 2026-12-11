<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Design;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Design\OutputSummary> */
final class OutputSummaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Design\OutputSummary::class;
}
