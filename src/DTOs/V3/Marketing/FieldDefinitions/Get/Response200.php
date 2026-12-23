<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Get;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{ListFieldDefinitionResponse200CustomFields, ReservedFieldDefinitionsResponse};
use \SendGridSDK\DTOs\McCustomFieldsMetadata;

#[Schema('{"minProperties":0,"maxProperties":500}')]
final class Response200 extends DTO
{
    public McCustomFieldsMetadata $_metadata;

    #[Required]
    public ListFieldDefinitionResponse200CustomFields $custom_fields;

    #[Required]
    public ReservedFieldDefinitionsResponse $reserved_fields;
}
