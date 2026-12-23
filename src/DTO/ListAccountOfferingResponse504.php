<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse504Errors;

final class ListAccountOfferingResponse504 extends DTO
{
    public ListAccountOfferingResponse504Errors $errors;
}
