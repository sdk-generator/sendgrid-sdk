<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse401Errors;

final class Response401 extends DTO
{
    public UpdateFooterResponse401Errors $errors;
}
