<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\IntegrationPatch\{Filters, Properties};
use \SendGridSDK\Enums\Destination1;

final class IntegrationPatch extends DTO
{
    public Destination1 $destination;

    public Filters $filters;

    public string $label;

    public Properties $properties;
}
