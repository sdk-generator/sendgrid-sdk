<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse500Errors;

final class UpdateFooterResponse500 extends DTO
{
    public UpdateFooterResponse500Errors $errors;
}
