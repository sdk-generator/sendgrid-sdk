<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Destination3;

final class Integration extends DTO
{
    public Destination3 $destination;

    public IntegrationFilters $filters;

    public string $integration_id;

    public string $label;

    public IntegrationProperties $properties;

    public string $user_id;
}
