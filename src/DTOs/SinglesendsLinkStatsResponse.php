<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SinglesendsLinkStatsResponse\Results;

final class SinglesendsLinkStatsResponse extends DTO
{
    #[Required]
    public LinkTrackingMetadata $_metadata;

    #[Required]
    public Results $results;

    public int $total_clicks;
}
