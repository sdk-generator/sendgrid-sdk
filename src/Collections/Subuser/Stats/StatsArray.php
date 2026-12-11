<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Subuser\Stats;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Subuser\Stats\StatsDTO> */
final class StatsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Subuser\Stats\StatsDTO::class;
}
