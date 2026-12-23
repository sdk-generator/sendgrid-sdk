<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse400Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class ImportContactResponse400 extends DTO
{
    #[Required]
    public ImportContactResponse400Errors $errors;
}
