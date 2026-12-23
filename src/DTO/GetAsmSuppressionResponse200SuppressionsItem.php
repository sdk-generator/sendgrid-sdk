<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetAsmSuppressionResponse200SuppressionsItem extends DTO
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
