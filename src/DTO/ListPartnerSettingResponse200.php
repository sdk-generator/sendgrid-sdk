<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPartnerSettingResponse200Result;

final class ListPartnerSettingResponse200 extends DTO
{
    public ListPartnerSettingResponse200Result $result;
}
