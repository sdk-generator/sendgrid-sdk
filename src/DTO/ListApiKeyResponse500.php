<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListApiKeyResponse500Errors;

final class ListApiKeyResponse500 extends DTO
{
    public ListApiKeyResponse500Errors $errors;
}
