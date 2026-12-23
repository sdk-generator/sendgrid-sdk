<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RequestCsvResponse400Errors;

final class RequestCsvResponse400 extends DTO
{
    public RequestCsvResponse400Errors $errors;
}
