<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse401Errors;

final class Response401 extends DTO
{
    public ListTemplateResponse401Errors $errors;
}
