<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse400Errors;

final class UpdateFooterResponse400 extends DTO
{
    public UpdateFooterResponse400Errors $errors;
}
