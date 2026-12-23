<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportContactResponse500Errors;

final class Response500 extends DTO
{
    public ExportContactResponse500Errors $errors;
}
