<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Scopes\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    #[Required]
    public Strings $scopes;
}
