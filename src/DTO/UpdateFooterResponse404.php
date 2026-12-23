<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateFooterResponse404Errors;

final class UpdateFooterResponse404 extends DTO
{
    public UpdateFooterResponse404Errors $errors;
}
