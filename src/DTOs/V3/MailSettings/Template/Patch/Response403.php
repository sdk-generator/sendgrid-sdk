<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse403Errors;

final class Response403 extends DTO
{
    public UpdateTemplateResponse403Errors $errors;
}
