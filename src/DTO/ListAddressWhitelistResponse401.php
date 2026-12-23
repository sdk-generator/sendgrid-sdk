<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse401Errors;

final class ListAddressWhitelistResponse401 extends DTO
{
    public ListAddressWhitelistResponse401Errors $errors;
}
