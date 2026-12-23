<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListGlobalSuppressionResponse200Item extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public string $email;
}
