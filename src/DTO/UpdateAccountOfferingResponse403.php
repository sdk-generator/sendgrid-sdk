<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse403Errors;

final class UpdateAccountOfferingResponse403 extends DTO
{
    public UpdateAccountOfferingResponse403Errors $errors;
}
