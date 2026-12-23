<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse502Errors;

final class ListOfferingResponse502 extends DTO
{
    public ListOfferingResponse502Errors $errors;
}
