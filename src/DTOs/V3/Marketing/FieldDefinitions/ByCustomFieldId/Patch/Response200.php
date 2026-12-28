<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Patch;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\McCustomFieldsMetadata;
use \SendGridSDK\Enums\FieldType2;

final class Response200 extends DTO
{
    public McCustomFieldsMetadata $_metadata;

    #[Required]
    public FieldType2 $field_type;

    #[Required]
    public string $id;

    #[Required, Length(min: 1, max: 100)]
    public string $name;
}
