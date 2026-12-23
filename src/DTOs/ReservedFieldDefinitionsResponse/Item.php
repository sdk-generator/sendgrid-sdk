<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ReservedFieldDefinitionsResponse;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\FieldType1;

final class Item extends DTO
{
    public FieldType1 $field_type;

    #[Length(min: 1, max: 100)]
    public string $name;

    public bool $read_only;
}
