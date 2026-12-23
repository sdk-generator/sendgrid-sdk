<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocksResponseItem extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public string $email;

    #[Required]
    public string $reason;

    #[Required]
    public string $status;
}
