<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Now\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $status;
}
