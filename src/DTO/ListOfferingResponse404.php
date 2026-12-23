<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse404Errors;

final class ListOfferingResponse404 extends DTO
{
    public ListOfferingResponse404Errors $errors;
}
