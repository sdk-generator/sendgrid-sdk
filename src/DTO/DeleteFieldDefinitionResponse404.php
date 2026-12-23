<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteFieldDefinitionResponse404Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class DeleteFieldDefinitionResponse404 extends DTO
{
    #[Required]
    public DeleteFieldDefinitionResponse404Errors $errors;
}
