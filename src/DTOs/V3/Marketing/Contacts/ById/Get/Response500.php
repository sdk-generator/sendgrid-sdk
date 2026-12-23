<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactResponse500Errors;

final class Response500 extends DTO
{
    public GetContactResponse500Errors $errors;
}
