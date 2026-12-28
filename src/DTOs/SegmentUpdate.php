<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SegmentUpdate extends DTO
{
    #[Length(min: 1, max: 100)]
    public string $name;

    public string $query_dsl;
}
