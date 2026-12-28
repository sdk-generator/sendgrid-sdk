<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $name;
}
