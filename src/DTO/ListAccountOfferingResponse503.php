<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse503Errors;

final class ListAccountOfferingResponse503 extends DTO
{
    public ListAccountOfferingResponse503Errors $errors;
}
