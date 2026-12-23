<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSuppressionBouncesClassificationsResponse200ResultItemStats;

final class ListSuppressionBouncesClassificationsResponse200ResultItem extends DTO
{
    public string $date;

    public ListSuppressionBouncesClassificationsResponse200ResultItemStats $stats;
}
