<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationInputFiltersEmailEvents;

final class IntegrationInputFilters extends DTO
{
    #[Required]
    public IntegrationInputFiltersEmailEvents $email_events;
}
