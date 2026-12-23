<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListAsmSuppressionResponse200Item extends DTO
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
