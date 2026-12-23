<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateContactResponse500Errors;

final class UpdateContactResponse500 extends DTO
{
    public UpdateContactResponse500Errors $errors;
}
