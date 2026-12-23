<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse404Errors;

final class ListMailSettingResponse404 extends DTO
{
    public ListMailSettingResponse404Errors $errors;
}
