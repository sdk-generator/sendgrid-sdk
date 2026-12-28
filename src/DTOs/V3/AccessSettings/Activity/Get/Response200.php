<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Activity\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\AccessSettings\Activity\Get\Response200\Result;

final class Response200 extends DTO
{
    #[Required]
    public Result $result;
}
