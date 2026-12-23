<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse401Errors;

final class ListAccountOfferingResponse401 extends DTO
{
    public ListAccountOfferingResponse401Errors $errors;
}
