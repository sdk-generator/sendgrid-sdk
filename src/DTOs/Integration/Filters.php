<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\Integration;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationFiltersEmailEvents;

final class Filters extends DTO
{
    public IntegrationFiltersEmailEvents $email_events;
}
