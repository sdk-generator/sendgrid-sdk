<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse500Errors;

final class UpdateAccountOfferingResponse500 extends DTO
{
    public UpdateAccountOfferingResponse500Errors $errors;
}
