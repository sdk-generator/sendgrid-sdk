<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse403Errors;

final class ListOfferingResponse403 extends DTO
{
    public ListOfferingResponse403Errors $errors;
}
