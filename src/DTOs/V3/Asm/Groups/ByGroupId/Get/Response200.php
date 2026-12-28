<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Get;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Length(max: 100)]
    public string $description;

    #[Required]
    public int $id;

    public bool $is_default;

    #[Length(max: 30)]
    public string $name;

    public int $unsubscribes;
}
