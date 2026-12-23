<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get\Response200\Suppressions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $description;

    #[Required]
    public int $id;

    #[Required]
    public bool $is_default;

    #[Required]
    public string $name;

    #[Required]
    public bool $suppressed;
}
