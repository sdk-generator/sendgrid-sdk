<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse504Errors;

final class ListOfferingResponse504 extends DTO
{
    public ListOfferingResponse504Errors $errors;
}
