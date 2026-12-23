<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse401Errors;

final class UpdateFooterResponse401 extends DTO
{
    public UpdateFooterResponse401Errors $errors;
}
