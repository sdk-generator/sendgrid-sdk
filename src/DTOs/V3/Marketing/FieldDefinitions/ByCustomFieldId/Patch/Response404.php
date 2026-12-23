<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Patch;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFieldDefinitionResponse404Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class Response404 extends DTO
{
    #[Required]
    public UpdateFieldDefinitionResponse404Errors $errors;
}
