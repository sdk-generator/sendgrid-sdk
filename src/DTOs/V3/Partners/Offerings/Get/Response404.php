<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse404Errors;

final class Response404 extends DTO
{
    public ListOfferingResponse404Errors $errors;
}
