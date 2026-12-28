<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Campaigns2xxArray;

final class Response200 extends DTO
{
    public Campaigns2xxArray $result;
}
