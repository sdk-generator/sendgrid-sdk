<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomFieldDefinitionsResponseArray, ReservedFieldDefinitionsResponse};
use \SendGridSDK\DTOs\McCustomFieldsMetadata;

final class Response200 extends DTO
{
    public McCustomFieldsMetadata $_metadata;

    #[Required]
    public CustomFieldDefinitionsResponseArray $custom_fields;

    #[Required]
    public ReservedFieldDefinitionsResponse $reserved_fields;
}
