<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse400Errors;

final class Response400 extends DTO
{
    public ListTemplateResponse400Errors $errors;
}
