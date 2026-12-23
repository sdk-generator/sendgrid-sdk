<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse403Errors;

final class ListMailSettingResponse403 extends DTO
{
    public ListMailSettingResponse403Errors $errors;
}
