<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Domains\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\VerifiedSenders\Domains\Get\Response200\Results;

final class Response200 extends DTO
{
    #[Required]
    public Results $results;
}
