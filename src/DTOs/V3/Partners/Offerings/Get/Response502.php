<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse502Errors;

final class Response502 extends DTO
{
    public ListOfferingResponse502Errors $errors;
}
