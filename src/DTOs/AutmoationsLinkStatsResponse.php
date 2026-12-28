<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AutmoationsLinkStatsResponse\Results;

final class AutmoationsLinkStatsResponse extends DTO
{
    #[Required]
    public LinkTrackingMetadata $_metadata;

    #[Required]
    public Results $results;

    #[Required]
    public int $total_clicks;
}
