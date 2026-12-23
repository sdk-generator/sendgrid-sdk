<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates\ByTemplateId;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    #[Length(max: 100)]
    public string $name;
}
