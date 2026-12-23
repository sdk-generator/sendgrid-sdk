<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFieldDefinitionResponse400Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class UpdateFieldDefinitionResponse400 extends DTO
{
    #[Required]
    public UpdateFieldDefinitionResponse400Errors $errors;
}
