<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse403Errors;

final class UpdateFooterResponse403 extends DTO
{
    public UpdateFooterResponse403Errors $errors;
}
