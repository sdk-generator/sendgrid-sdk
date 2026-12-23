<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse404Errors;

final class Response404 extends DTO
{
    public UpdateFooterResponse404Errors $errors;
}
