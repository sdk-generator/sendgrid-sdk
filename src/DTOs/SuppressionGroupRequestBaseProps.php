<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SuppressionGroupRequestBaseProps extends DTO
{
    #[Length(max: 100)]
    public string $description;

    public bool $is_default;

    #[Length(max: 30)]
    public string $name;
}
