<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse401Errors;

final class ListOfferingResponse401 extends DTO
{
    public ListOfferingResponse401Errors $errors;
}
