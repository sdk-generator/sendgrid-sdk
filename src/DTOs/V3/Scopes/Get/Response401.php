<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Scopes\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Scopes\Get\Response401\Errors;

final class Response401 extends DTO
{
    #[Required]
    public Errors $errors;
}
