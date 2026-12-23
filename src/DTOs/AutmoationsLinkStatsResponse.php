<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AutmoationsLinkStatsResponseResults;

final class AutmoationsLinkStatsResponse extends DTO
{
    #[Required]
    public LinkTrackingMetadata $_metadata;

    #[Required]
    public AutmoationsLinkStatsResponseResults $results;

    #[Required]
    public int $total_clicks;
}
