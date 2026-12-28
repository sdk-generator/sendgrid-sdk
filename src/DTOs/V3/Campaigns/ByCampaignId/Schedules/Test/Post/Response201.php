<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Test\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    #[Required]
    public string $to;
}
