<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse504Errors;

final class Response504 extends DTO
{
    public ListOfferingResponse504Errors $errors;
}
