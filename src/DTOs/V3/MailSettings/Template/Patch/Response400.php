<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse400Errors;

final class Response400 extends DTO
{
    public UpdateTemplateResponse400Errors $errors;
}
