<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SuppressionGroup extends DTO
{
    #[Required, Length(max: 100)]
    public string $description;

    #[Required]
    public float $id;

    public bool $is_default;

    #[Required, Length(max: 30)]
    public string $name;

    public int $unsubscribes;
}
