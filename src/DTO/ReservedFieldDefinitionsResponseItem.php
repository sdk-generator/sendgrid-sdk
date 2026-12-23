<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\FieldType;

final class ReservedFieldDefinitionsResponseItem extends DTO
{
    public FieldType $field_type;

    #[Length(min: 1, max: 100)]
    public string $name;

    public bool $read_only;
}
