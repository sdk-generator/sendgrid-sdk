<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse403Errors;

final class Response403 extends DTO
{
    public ListOfferingResponse403Errors $errors;
}
