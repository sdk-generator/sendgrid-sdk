<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse401Errors;

final class Response401 extends DTO
{
    public ListOfferingResponse401Errors $errors;
}
