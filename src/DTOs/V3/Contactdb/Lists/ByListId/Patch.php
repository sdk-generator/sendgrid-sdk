<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    #[Required]
    public string $name;
}
