<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IntegrationPatch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\DestinationRegion;

final class Properties extends DTO
{
    public DestinationRegion $destination_region;

    public string $write_key;
}
