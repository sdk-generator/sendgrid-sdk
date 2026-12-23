<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ScheduleCampaignResponse201 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public int $send_at;

    #[Wire('status')]
    public const string STATUS = 'Scheduled';
}
