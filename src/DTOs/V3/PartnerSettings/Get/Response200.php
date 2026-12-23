<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\PartnerSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPartnerSettingResponse200Result;

final class Response200 extends DTO
{
    public ListPartnerSettingResponse200Result $result;
}
