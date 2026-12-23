<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse401Errors;

final class UpdateAccountOfferingResponse401 extends DTO
{
    public UpdateAccountOfferingResponse401Errors $errors;
}
