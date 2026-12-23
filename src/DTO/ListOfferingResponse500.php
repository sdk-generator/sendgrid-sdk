<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse500Errors;

final class ListOfferingResponse500 extends DTO
{
    public ListOfferingResponse500Errors $errors;
}
