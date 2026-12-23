<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse503Errors;

final class ListOfferingResponse503 extends DTO
{
    public ListOfferingResponse503Errors $errors;
}
