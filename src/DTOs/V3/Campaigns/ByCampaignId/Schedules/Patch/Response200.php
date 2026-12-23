<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public int $send_at;

    #[Required]
    public string $status;
}
