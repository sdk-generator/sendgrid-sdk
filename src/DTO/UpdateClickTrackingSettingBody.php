<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateClickTrackingSettingBody extends DTO
{
    public bool $enabled;
}
