<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse500Errors;

final class ListAccountOfferingResponse500 extends DTO
{
    public ListAccountOfferingResponse500Errors $errors;
}
