<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSuppressionBouncesClassificationsResponse200ResultItemStats;

final class GetSuppressionBouncesClassificationsResponse200ResultItem extends DTO
{
    public string $date;

    public GetSuppressionBouncesClassificationsResponse200ResultItemStats $stats;
}
