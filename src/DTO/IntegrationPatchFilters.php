<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationPatchFiltersEmailEvents;

final class IntegrationPatchFilters extends DTO
{
    public IntegrationPatchFiltersEmailEvents $email_events;
}
