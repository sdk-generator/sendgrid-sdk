<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse404Errors;

final class ListAccountOfferingResponse404 extends DTO
{
    public ListAccountOfferingResponse404Errors $errors;
}
