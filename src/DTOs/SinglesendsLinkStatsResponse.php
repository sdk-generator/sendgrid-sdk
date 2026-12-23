<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SinglesendsLinkStatsResponseResults;

final class SinglesendsLinkStatsResponse extends DTO
{
    #[Required]
    public LinkTrackingMetadata $_metadata;

    #[Required]
    public SinglesendsLinkStatsResponseResults $results;

    public int $total_clicks;
}
