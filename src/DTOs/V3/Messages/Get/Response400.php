<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMessageResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public ListMessageResponse400Errors $errors;
}
