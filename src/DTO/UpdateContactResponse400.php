<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateContactResponse400Errors;

final class UpdateContactResponse400 extends DTO
{
    public UpdateContactResponse400Errors $errors;
}
