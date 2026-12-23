<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactResponse400Errors;

final class Response400 extends DTO
{
    public ListContactResponse400Errors $errors;
}
