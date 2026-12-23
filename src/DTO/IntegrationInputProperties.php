<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\DestinationRegion;

final class IntegrationInputProperties extends DTO
{
    #[Required]
    public DestinationRegion $destination_region;

    #[Required]
    public string $write_key;
}
