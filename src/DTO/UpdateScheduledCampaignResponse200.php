<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateScheduledCampaignResponse200 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public int $send_at;

    #[Required]
    public string $status;
}
