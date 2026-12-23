<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse401Errors;

final class Response401 extends DTO
{
    public UpdateTemplateResponse401Errors $errors;
}
