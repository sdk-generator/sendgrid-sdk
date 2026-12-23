<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse403Errors;

final class ListAccountOfferingResponse403 extends DTO
{
    public ListAccountOfferingResponse403Errors $errors;
}
