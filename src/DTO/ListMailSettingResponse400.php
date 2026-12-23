<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse400Errors;

final class ListMailSettingResponse400 extends DTO
{
    public ListMailSettingResponse400Errors $errors;
}
