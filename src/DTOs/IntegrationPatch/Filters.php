<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IntegrationPatch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationPatchFiltersEmailEvents;

final class Filters extends DTO
{
    public IntegrationPatchFiltersEmailEvents $email_events;
}
