<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\TrackingSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTrackingSettingResponse200Result;

final class Response200 extends DTO
{
    public ListTrackingSettingResponse200Result $result;
}
