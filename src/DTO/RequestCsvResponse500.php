<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RequestCsvResponse500Errors;

final class RequestCsvResponse500 extends DTO
{
    public RequestCsvResponse500Errors $errors;
}
