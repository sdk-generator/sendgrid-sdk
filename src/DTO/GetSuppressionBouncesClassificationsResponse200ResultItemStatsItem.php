<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSuppressionBouncesClassificationsResponse200ResultItemStatsItem extends DTO
{
    public int $count;

    public string $domain;
}
