<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class McCustomFieldsMetadata extends DTO
{
    #[Range(min: 0)]
    public int $count;

    public string $next;

    public string $prev;

    public string $self;
}
