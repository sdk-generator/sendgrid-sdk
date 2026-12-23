<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTrackingSettingResponse200Result;

final class ListTrackingSettingResponse200 extends DTO
{
    public ListTrackingSettingResponse200Result $result;
}
