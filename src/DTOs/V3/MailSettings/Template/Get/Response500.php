<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse500Errors;

final class Response500 extends DTO
{
    public ListTemplateResponse500Errors $errors;
}
