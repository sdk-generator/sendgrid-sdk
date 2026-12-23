<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse500Errors;

final class Response500 extends DTO
{
    public ListOfferingResponse500Errors $errors;
}
