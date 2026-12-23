<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteParseSettingResponse500Errors;

final class DeleteParseSettingResponse500 extends DTO
{
    public DeleteParseSettingResponse500Errors $errors;
}
