<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateContactResponse500Errors;

final class Response500 extends DTO
{
    public UpdateContactResponse500Errors $errors;
}
