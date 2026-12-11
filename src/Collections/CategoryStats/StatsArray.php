<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\CategoryStats;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\CategoryStats\StatsDTO> */
final class StatsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\CategoryStats\StatsDTO::class;
}
