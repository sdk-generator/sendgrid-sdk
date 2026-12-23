<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse504Errors;

final class UpdateAccountOfferingResponse504 extends DTO
{
    public UpdateAccountOfferingResponse504Errors $errors;
}
