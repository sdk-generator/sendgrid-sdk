<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse500Errors;

final class Response500 extends DTO
{
    public UpdateTemplateResponse500Errors $errors;
}
