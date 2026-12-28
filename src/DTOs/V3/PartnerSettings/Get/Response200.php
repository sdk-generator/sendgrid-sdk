<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\PartnerSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\PartnerSettings\Get\Response200\Result;

final class Response200 extends DTO
{
    public Result $result;
}
