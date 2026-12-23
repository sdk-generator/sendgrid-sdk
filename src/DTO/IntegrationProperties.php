<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\DestinationRegion2;

final class IntegrationProperties extends DTO
{
    public DestinationRegion2 $destination_region;

    public string $write_key;
}
