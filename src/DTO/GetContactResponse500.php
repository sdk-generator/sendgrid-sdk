<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactResponse500Errors;

final class GetContactResponse500 extends DTO
{
    public GetContactResponse500Errors $errors;
}
