<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse404Errors;

final class Response404 extends DTO
{
    public ListTemplateResponse404Errors $errors;
}
