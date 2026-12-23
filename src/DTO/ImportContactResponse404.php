<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse404Errors;

#[Schema('{"properties":{"errors":{"uniqueItems":true}}}')]
final class ImportContactResponse404 extends DTO
{
    #[Required]
    public ImportContactResponse404Errors $errors;
}
