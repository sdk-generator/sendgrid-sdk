<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse403Errors;

final class Response403 extends DTO
{
    public ListTemplateResponse403Errors $errors;
}
