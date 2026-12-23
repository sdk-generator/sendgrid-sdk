<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSuppressionBouncesClassificationsResponse200ResultItemStats;

final class Item extends DTO
{
    public string $date;

    public ListSuppressionBouncesClassificationsResponse200ResultItemStats $stats;
}
