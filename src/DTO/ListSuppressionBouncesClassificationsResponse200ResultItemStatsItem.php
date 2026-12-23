<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Classification;

final class ListSuppressionBouncesClassificationsResponse200ResultItemStatsItem extends DTO
{
    public Classification $classification;

    public int $count;
}
