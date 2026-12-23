<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationFiltersEmailEvents;

final class IntegrationFilters extends DTO
{
    public IntegrationFiltersEmailEvents $email_events;
}
