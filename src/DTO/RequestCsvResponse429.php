<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RequestCsvResponse429Errors;

final class RequestCsvResponse429 extends DTO
{
    public RequestCsvResponse429Errors $errors;
}
