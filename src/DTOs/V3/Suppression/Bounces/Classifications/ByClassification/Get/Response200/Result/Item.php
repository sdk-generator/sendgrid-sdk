<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSuppressionBouncesClassificationsResponse200ResultItemStats;

final class Item extends DTO
{
    public string $date;

    public GetSuppressionBouncesClassificationsResponse200ResultItemStats $stats;
}
