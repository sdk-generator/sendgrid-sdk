<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Post;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public int $send_at;

    #[Wire('status')]
    public const string STATUS = 'Scheduled';
}
