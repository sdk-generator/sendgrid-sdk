<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse404Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class Response404 extends DTO
{
    #[Required]
    public ImportContactResponse404Errors $errors;
}
