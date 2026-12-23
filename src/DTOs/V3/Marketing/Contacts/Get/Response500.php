<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactResponse500Errors;

final class Response500 extends DTO
{
    public ListContactResponse500Errors $errors;
}
