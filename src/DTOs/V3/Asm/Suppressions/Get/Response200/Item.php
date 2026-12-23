<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Suppressions\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $created_at;

    #[Required]
    public string $email;

    #[Required]
    public int $group_id;

    #[Required]
    public string $group_name;
}
