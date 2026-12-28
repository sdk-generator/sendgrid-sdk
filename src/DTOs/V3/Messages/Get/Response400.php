<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Messages\Get\Response400\Errors;

final class Response400 extends DTO
{
    #[Required]
    public Errors $errors;
}
