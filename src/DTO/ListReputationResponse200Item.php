<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListReputationResponse200Item extends DTO
{
    #[Required]
    public float $reputation;

    #[Required]
    public string $username;
}
