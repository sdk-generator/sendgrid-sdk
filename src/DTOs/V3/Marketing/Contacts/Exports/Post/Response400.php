<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportContactResponse400Errors;

final class Response400 extends DTO
{
    public ExportContactResponse400Errors $errors;
}
