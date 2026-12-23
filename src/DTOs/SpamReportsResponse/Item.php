<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SpamReportsResponse;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public string $email;

    #[Required]
    public string $ip;
}
