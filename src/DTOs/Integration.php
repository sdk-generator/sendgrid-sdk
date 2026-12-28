<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\Integration\{Filters, Properties};
use \SendGridSDK\Enums\Destination3;

final class Integration extends DTO
{
    public Destination3 $destination;

    public Filters $filters;

    public string $integration_id;

    public string $label;

    public Properties $properties;

    public string $user_id;
}
