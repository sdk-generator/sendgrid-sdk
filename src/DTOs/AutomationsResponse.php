<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AutomationsResponseResults;

final class AutomationsResponse extends DTO
{
    public McStatsMetadata $_metadata;

    #[Required]
    public AutomationsResponseResults $results;
}
