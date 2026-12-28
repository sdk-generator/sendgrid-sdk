<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Activity\Get\Response200\Result;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public bool $allowed;

    #[Required]
    public string $auth_method;

    #[Required]
    public int $first_at;

    #[Required]
    public string $ip;

    #[Required]
    public int $last_at;

    #[Required]
    public string $location;
}
