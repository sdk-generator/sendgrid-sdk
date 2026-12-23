<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListApiKeyResponse200Result;

final class ListApiKeyResponse200 extends DTO
{
    public ListApiKeyResponse200Result $result;
}
