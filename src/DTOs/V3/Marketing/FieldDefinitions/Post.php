<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\FieldType;

final class Post extends DTO
{
    #[Required]
    public FieldType $field_type;

    #[Required, Length(min: 1, max: 100)]
    public string $name;
}
