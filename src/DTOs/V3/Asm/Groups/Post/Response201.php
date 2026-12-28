<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Groups\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    #[Required]
    public string $description;

    #[Required]
    public int $id;

    #[Required]
    public bool $is_default;

    #[Required]
    public string $name;
}
