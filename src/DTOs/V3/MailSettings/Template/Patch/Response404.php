<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\MailSettings\Template\Patch\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
