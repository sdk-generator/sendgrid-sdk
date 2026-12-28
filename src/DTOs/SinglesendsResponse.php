<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SinglesendsResponse\Results;

final class SinglesendsResponse extends DTO
{
    #[Required]
    public McStatsMetadata $_metadata;

    #[Required]
    public Results $results;
}
