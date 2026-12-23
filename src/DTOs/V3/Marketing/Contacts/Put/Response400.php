<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateContactResponse400Errors;

final class Response400 extends DTO
{
    public UpdateContactResponse400Errors $errors;
}
