<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\CategoryStats> */
final class CategoryStatsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\CategoryStats::class;
}
