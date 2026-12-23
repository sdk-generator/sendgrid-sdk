<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendCampaignResponse201 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $status;
}
