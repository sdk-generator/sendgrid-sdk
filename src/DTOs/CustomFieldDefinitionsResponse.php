<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\FieldType2;

final class CustomFieldDefinitionsResponse extends DTO
{
    #[Required]
    public FieldType2 $field_type;

    #[Required]
    public string $id;

    #[Required, Length(min: 1, max: 100)]
    public string $name;
}
