<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Subusers\Reputations\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public float $reputation;

    #[Required]
    public string $username;
}
