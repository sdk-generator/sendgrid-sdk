<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse401Errors;

final class ListMailSettingResponse401 extends DTO
{
    public ListMailSettingResponse401Errors $errors;
}
