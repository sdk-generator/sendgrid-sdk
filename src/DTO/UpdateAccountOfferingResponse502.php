<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse502Errors;

final class UpdateAccountOfferingResponse502 extends DTO
{
    public UpdateAccountOfferingResponse502Errors $errors;
}
