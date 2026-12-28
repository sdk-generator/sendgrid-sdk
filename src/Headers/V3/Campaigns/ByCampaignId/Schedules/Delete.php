<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Campaigns\ByCampaignId\Schedules;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
