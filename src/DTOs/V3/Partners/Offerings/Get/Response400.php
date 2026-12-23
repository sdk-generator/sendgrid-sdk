<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Offerings\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public ListOfferingResponse400Errors $errors;
}
