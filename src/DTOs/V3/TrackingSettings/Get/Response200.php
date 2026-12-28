<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\TrackingSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\TrackingSettings\Get\Response200\Result;

final class Response200 extends DTO
{
    public Result $result;
}
