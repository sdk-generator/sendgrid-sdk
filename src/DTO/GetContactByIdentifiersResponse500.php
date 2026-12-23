<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactByIdentifiersResponse500Errors;

final class GetContactByIdentifiersResponse500 extends DTO
{
    public GetContactByIdentifiersResponse500Errors $errors;
}
