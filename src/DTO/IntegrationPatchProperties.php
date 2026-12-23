<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\DestinationRegion;

final class IntegrationPatchProperties extends DTO
{
    public DestinationRegion $destination_region;

    public string $write_key;
}
