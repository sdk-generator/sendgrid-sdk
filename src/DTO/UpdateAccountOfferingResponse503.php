<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse503Errors;

final class UpdateAccountOfferingResponse503 extends DTO
{
    public UpdateAccountOfferingResponse503Errors $errors;
}
