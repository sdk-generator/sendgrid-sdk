<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse502Errors;

final class ListAccountOfferingResponse502 extends DTO
{
    public ListAccountOfferingResponse502Errors $errors;
}
