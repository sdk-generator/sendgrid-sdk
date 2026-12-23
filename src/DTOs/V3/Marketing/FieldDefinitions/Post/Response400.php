<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\Post;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateFieldDefinitionResponse400Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class Response400 extends DTO
{
    #[Required]
    public CreateFieldDefinitionResponse400Errors $errors;
}
